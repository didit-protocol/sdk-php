<?php

declare(strict_types=1);

namespace Didit\Core;

use Didit\Exception\ApiConnectionException;
use Didit\Exception\ApiStatusException;
use Didit\Exception\ConfigurationException;
use Didit\Exception\DiditException;
use Didit\RequestOptions;
use Didit\Version;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Log\LoggerInterface;

/**
 * Builds, sends and retries API requests.
 *
 * @internal
 */
final class Requester
{
    private const IDEMPOTENCY_HEADER = 'Idempotency-Key';

    private const IDEMPOTENCY_METHODS = ['POST', 'PUT', 'PATCH', 'DELETE'];

    private const IDEMPOTENT_METHODS = ['GET', 'HEAD', 'PUT', 'DELETE', 'OPTIONS'];
    private const INITIAL_BACKOFF = 0.5;
    private const MAX_BACKOFF = 8.0;
    private const MAX_RETRY_AFTER = 60.0;
    private const CLIENT_HEADER = 'php/' . Version::VERSION;
    private const USER_AGENT = 'didit-php/' . Version::VERSION . ' (PHP ' . \PHP_VERSION . '; ' . \PHP_OS_FAMILY . ')';

    /** @var \Closure(float): void */
    private readonly \Closure $sleep;

    /** @var \Closure(): float */
    private readonly \Closure $random;

    /** @var \Closure(): float */
    private readonly \Closure $now;

    /**
     * @param (callable(float): void)|null $sleep sleeps for the given seconds
     * @param (callable(): float)|null $random returns a float in [0, 1)
     * @param (callable(): float)|null $now returns the current unix time in seconds
     */
    public function __construct(
        public readonly ClientOptions $options,
        private readonly HttpTransport $transport,
        private readonly RequestFactoryInterface $requestFactory,
        private readonly StreamFactoryInterface $streamFactory,
        private readonly ?LoggerInterface $logger = null,
        ?callable $sleep = null,
        ?callable $random = null,
        ?callable $now = null,
    ) {
        $this->sleep = null === $sleep ? static function (float $seconds): void {
            if ($seconds > 0) {
                usleep((int) round($seconds * 1_000_000));
            }
        } : $sleep(...);
        $this->random = null === $random ? static fn (): float => mt_rand() / (mt_getrandmax() + 1) : $random(...);
        $this->now = null === $now ? static fn (): float => microtime(true) : $now(...);
    }

    /**
     * The same transport and factories with other options.
     */
    public function withOptions(ClientOptions $options): self
    {
        return new self($options, $this->transport, $this->requestFactory, $this->streamFactory, $this->logger, $this->sleep, $this->random, $this->now);
    }

    /**
     * Sends an operation and returns its 2xx response.
     *
     * @param array<string, string|int> $pathParams
     * @param array<string, mixed> $params
     *
     * @throws DiditException
     */
    public function request(Operation $operation, array $pathParams, array $params, ?RequestOptions $requestOptions): RawResponse
    {
        $options = $this->options->merge($requestOptions);
        $path = $this->expandPath($operation, $pathParams, $options);

        $query = [];
        $headers = [];
        $body = [];
        $leftoversToQuery = [] === $operation->bodyTypes && \in_array($operation->method, ['GET', 'HEAD', 'DELETE'], true);
        foreach ($params as $key => $value) {
            if (isset($operation->query[$key])) {
                $query[$operation->query[$key]] = $value;
            } elseif (isset($operation->headers[$key])) {
                if (null !== $value) {
                    $headers[$operation->headers[$key]] = self::scalarString($value, $key);
                }
            } elseif ($leftoversToQuery) {
                $query[$key] = $value;
            } else {
                $body[$key] = $value;
            }
        }
        if (null !== $requestOptions && [] !== $requestOptions->extraQuery) {
            foreach ($requestOptions->extraQuery as $key => $value) {
                $query[$key] = $value;
            }
        }

        $this->applyIdempotencyKey($operation->method, $headers, $requestOptions);

        $url = $this->baseUrl($operation, $options) . $path . ([] === $query ? '' : self::queryString($query));

        return $this->send($operation, $url, $path, $headers, [] === $operation->bodyTypes && [] === $body ? null : $body, $options);
    }

    /**
     * Sends a list operation and returns its first page.
     *
     * @template T
     *
     * @param array<string, string|int> $pathParams
     * @param array<string, mixed> $params
     * @param callable(mixed): (T|null) $item
     *
     * @return Page<T>
     */
    public function requestPage(Operation $operation, array $pathParams, array $params, ?RequestOptions $requestOptions, callable $item): Page
    {
        $response = $this->request($operation, $pathParams, $params, $requestOptions);
        $options = $this->options->merge($requestOptions);
        $basePath = parse_url($this->baseUrl($operation, $options), \PHP_URL_PATH);
        $currentPath = (\is_string($basePath) ? rtrim($basePath, '/') : '') . $response->path;

        return Page::fromResponse($response, $item, $this->nextPageFetcher($operation, $options, $item, $currentPath));
    }

    /**
     * @template T
     *
     * @param callable(mixed): (T|null) $item
     *
     * @return \Closure(string): Page<T>
     */
    private function nextPageFetcher(Operation $operation, ClientOptions $options, callable $item, string $currentPath): \Closure
    {
        return function (string $next) use ($operation, $options, $item, $currentPath): Page {
            [$url, $path] = $this->resolveNextUrl($next, $this->baseUrl($operation, $options), $currentPath);
            $response = $this->send($operation, $url, $path, [], null, $options);

            return Page::fromResponse($response, $item, $this->nextPageFetcher($operation, $options, $item, $path));
        };
    }

    /**
     * Resolves a pagination link against the base URL. A link to another
     * origin is refused, so the API key never leaves the configured origin.
     *
     * @return array{string, string} [absolute URL, path]
     */
    public function resolveNextUrl(string $next, string $baseUrl, ?string $currentPath = null): array
    {
        $link = parse_url($next);
        $base = parse_url($baseUrl);
        if (false === $link || false === $base || !isset($base['scheme'], $base['host'])) {
            throw new DiditException('Invalid pagination link.');
        }
        if (isset($link['host'])) {
            $linkScheme = strtolower($link['scheme'] ?? '');
            $baseScheme = strtolower($base['scheme']);
            $sameHost = strtolower($link['host']) === strtolower($base['host']);
            $basePort = self::port($base['port'] ?? null, $baseScheme);
            if ($linkScheme === $baseScheme) {
                $sameOrigin = $sameHost && self::port($link['port'] ?? null, $linkScheme) === $basePort;
            } else {
                // An http link to the same host is followed over the configured https origin.
                $sameOrigin = $sameHost && 'http' === $linkScheme && 'https' === $baseScheme
                    && !isset($link['port']) && 443 === $basePort;
            }
            if (!$sameOrigin || isset($link['user']) || isset($link['pass'])) {
                throw new DiditException('Refusing to follow a pagination link to another origin.');
            }
        }
        $origin = $base['scheme'] . '://' . $base['host'] . (isset($base['port']) ? ':' . $base['port'] : '');
        if (isset($link['path'])) {
            $path = $link['path'];
        } elseif (!isset($link['scheme']) && !isset($link['host']) && isset($link['query'])) {
            $path = (null !== $currentPath && '' !== $currentPath) ? $currentPath : ($base['path'] ?? '/');
        } else {
            $path = '/';
        }
        if (!str_starts_with($path, '/')) {
            $path = '/' . $path;
        }

        return [$origin . $path . (isset($link['query']) ? '?' . $link['query'] : ''), $path];
    }

    /**
     * @param array<string, string> $operationHeaders
     * @param array<string, mixed>|null $params body parameters, or null for no request body
     */
    private function send(Operation $operation, string $url, string $path, array $operationHeaders, ?array $params, ClientOptions $options): RawResponse
    {
        $headers = $this->headers($operation, $options, $operationHeaders);
        $body = null === $params ? null : $this->encodeBody($operation, $params);
        $method = $operation->method;
        $hasKey = isset($headers[self::IDEMPOTENCY_HEADER]);

        for ($attempt = 0;; ++$attempt) {
            $request = $this->buildRequest($method, $url, $headers, $body);
            $started = null === $this->logger ? 0.0 : ($this->now)();
            try {
                $psrResponse = $this->transport->send($request, $options->timeout);
            } catch (ApiConnectionException $e) {
                $this->log($method, $path, null, $started, $attempt);
                if ($attempt < $options->maxRetries && $this->shouldRetryConnection($method, $e, $hasKey)) {
                    ($this->sleep)($this->backoff($attempt, null));
                    continue;
                }

                throw $e;
            }

            $response = new RawResponse($psrResponse, $method, $path);
            $this->log($method, $path, $response, $started, $attempt);
            if ($response->status >= 200 && $response->status < 300) {
                return $response;
            }
            if ($attempt < $options->maxRetries && ($this->shouldRetryStatus($method, $response->status, $hasKey) || ($hasKey && self::isIdempotencyKeyInProgress($response)))) {
                ($this->sleep)($this->backoff($attempt, $response->header('retry-after')));
                continue;
            }

            throw ApiStatusException::create($response, array_values(array_filter([$options->apiKey(), $options->accountToken()], 'is_string')));
        }
    }

    public function shouldRetryConnection(string $method, ApiConnectionException $e, bool $hasIdempotencyKey = false): bool
    {
        if ($hasIdempotencyKey || \in_array($method, self::IDEMPOTENT_METHODS, true)) {
            return true;
        }

        // POST and PATCH: only when the request cannot have reached the server.
        return !$e->mayHaveReachedServer;
    }

    public function shouldRetryStatus(string $method, int $status, bool $hasIdempotencyKey = false): bool
    {
        if (429 === $status) {
            return true;
        }
        if (!$hasIdempotencyKey && !\in_array($method, self::IDEMPOTENT_METHODS, true)) {
            return false;
        }

        return 408 === $status || $status >= 500;
    }

    /**
     * A 409 whose JSON `code` says the first request with this key is still running.
     */
    private static function isIdempotencyKeyInProgress(RawResponse $response): bool
    {
        if (409 !== $response->status) {
            return false;
        }
        $body = $response->parsedBody();

        return \is_array($body) && 'idempotency_key_in_progress' === ($body['code'] ?? null);
    }

    /**
     * Computes the effective idempotency key and leaves it as the only
     * `Idempotency-Key` entry of `$headers`, or none.
     *
     * Precedence, lowest first: a generated header parameter, a per-request raw
     * header, the `idempotencyKey` option. A client-wide default header of that
     * name is ignored (see `headers()`). Names are compared case-insensitively.
     *
     * @param array<string, string> $headers
     */
    private function applyIdempotencyKey(string $method, array &$headers, ?RequestOptions $requestOptions): void
    {
        if ([] === $headers && null === $requestOptions) {
            return;
        }
        $key = null;
        foreach ([$headers, $requestOptions->headers ?? []] as $source) {
            foreach ($source as $name => $value) {
                if (self::isIdempotencyHeader("{$name}")) {
                    $key = $value;
                }
            }
        }
        foreach ($headers as $name => $value) {
            if (self::isIdempotencyHeader("{$name}")) {
                unset($headers[$name]);
            }
        }
        $key = $requestOptions->idempotencyKey ?? $key;
        if (null === $key) {
            return;
        }
        self::validateIdempotencyKey($key);
        if (\in_array($method, self::IDEMPOTENCY_METHODS, true)) {
            $headers[self::IDEMPOTENCY_HEADER] = $key;
        }
    }

    private static function isIdempotencyHeader(string $name): bool
    {
        return 'idempotency-key' === strtolower($name);
    }

    private static function validateIdempotencyKey(string $key): void
    {
        // 1 to 255 printable ASCII characters (space to "~") that neither start nor end with a space: the key
        // travels as an HTTP header value that the server trims.
        if (1 !== preg_match('/\A(?:[!-~]|[!-~][ -~]{0,253}[!-~])\z/', $key)) {
            throw new ConfigurationException('The idempotency key must be a string of 1 to 255 printable ASCII characters that neither start nor end with a space.');
        }
    }

    /**
     * Seconds to wait before retry number `$attempt + 1`.
     */
    public function backoff(int $attempt, ?string $retryAfter): float
    {
        $fromHeader = $this->retryAfterSeconds($retryAfter);
        if (null !== $fromHeader) {
            return $fromHeader;
        }
        $cap = min(self::MAX_BACKOFF, self::INITIAL_BACKOFF * (2 ** $attempt));

        return $cap * ($this->random)();
    }

    private function retryAfterSeconds(?string $value): ?float
    {
        if (null === $value) {
            return null;
        }
        $value = trim($value);
        if (1 === preg_match('/^\d+(\.\d+)?$/', $value)) {
            return min(self::MAX_RETRY_AFTER, (float) $value);
        }
        $date = \DateTimeImmutable::createFromFormat(\DATE_RFC7231, $value, new \DateTimeZone('UTC'));
        if (false === $date) {
            return null;
        }

        return min(self::MAX_RETRY_AFTER, max(0.0, (float) $date->getTimestamp() - ($this->now)()));
    }

    /**
     * @param array<string, string|int> $pathParams
     */
    private function expandPath(Operation $operation, array $pathParams, ClientOptions $options): string
    {
        if ($operation->applicationScope) {
            if (null === $options->organizationId || null === $options->applicationId) {
                throw new ConfigurationException('This operation is scoped to an application: pass organizationId and applicationId to DiditClient, or set DIDIT_ORGANIZATION_ID and DIDIT_APPLICATION_ID.');
            }
            $pathParams['organization_id'] = $options->organizationId;
            $pathParams['application_id'] = $options->applicationId;
        }
        if (!str_contains($operation->path, '{')) {
            return $operation->path;
        }

        return (string) preg_replace_callback('/\{([^}]+)\}/', static function (array $match) use ($pathParams): string {
            $value = $pathParams[$match[1]] ?? null;
            if (null === $value || '' === (string) $value) {
                throw new \InvalidArgumentException(\sprintf('Missing path parameter "%s".', $match[1]));
            }
            // rawurlencode() keeps dots, and HTTP clients collapse "." and ".."
            // segments, which would send the request to another endpoint.
            if ('.' === (string) $value || '..' === (string) $value) {
                throw new \InvalidArgumentException(\sprintf('Path parameter "%s" must not be "." or "..".', $match[1]));
            }

            return rawurlencode((string) $value);
        }, $operation->path);
    }

    private function baseUrl(Operation $operation, ClientOptions $options): string
    {
        return Operation::BASE_ACCOUNT === $operation->base ? $options->accountBaseUrl : $options->baseUrl;
    }

    /**
     * @param array<string, string> $operationHeaders
     *
     * @return array<string, string>
     */
    private function headers(Operation $operation, ClientOptions $options, array $operationHeaders): array
    {
        $headers = [
            'Accept' => $operation->accept,
            'User-Agent' => self::USER_AGENT,
            'X-Didit-Client' => self::CLIENT_HEADER,
        ];
        foreach ($options->defaultHeaders as $name => $value) {
            // The SDK owns the credential headers, and a client-wide idempotency key is never sent.
            if (!\in_array(strtolower($name), ['x-api-key', 'authorization', 'idempotency-key'], true)) {
                $headers[$name] = $value;
            }
        }
        foreach ($operationHeaders as $name => $value) {
            $headers[$name] = $value;
        }

        switch ($operation->auth) {
            case Operation::AUTH_API_KEY:
                $apiKey = $options->apiKey();
                if (null === $apiKey) {
                    throw new ConfigurationException('Missing API key: pass apiKey to DiditClient or set the DIDIT_API_KEY environment variable.');
                }
                $headers['x-api-key'] = $apiKey;
                break;
            case Operation::AUTH_ACCOUNT_TOKEN:
                $accountToken = $options->accountToken();
                if (null === $accountToken) {
                    throw new ConfigurationException('Missing account token: call $didit->account->login(...) and pass the access token as accountToken.');
                }
                $headers['Authorization'] = 'Bearer ' . $accountToken;
                break;
        }

        return $headers;
    }

    public static function userAgent(): string
    {
        return self::USER_AGENT;
    }

    /**
     * @param array<string, string> $headers
     * @param array{string, string}|null $body
     */
    private function buildRequest(string $method, string $url, array $headers, ?array $body): RequestInterface
    {
        $request = $this->requestFactory->createRequest($method, $url);
        foreach ($headers as $name => $value) {
            $request = $request->withHeader($name, $value);
        }
        if (null !== $body) {
            $request = $request
                ->withHeader('Content-Type', $body[0])
                ->withBody($this->streamFactory->createStream($body[1]));
        }

        return $request;
    }

    /**
     * @param array<string, mixed> $body
     *
     * @return array{string, string} content type and encoded bytes
     */
    private function encodeBody(Operation $operation, array $body): array
    {
        $types = $operation->bodyTypes;
        $useMultipart = \in_array('multipart', $types, true)
            && (!\in_array('json', $types, true) || Multipart::containsFile($body));

        $hints = $operation->jsonHints;
        if ($useMultipart) {
            $boundary = 'didit-' . bin2hex(random_bytes(16));

            return ['multipart/form-data; boundary=' . $boundary, Multipart::encode($body, $boundary, $hints)];
        }

        return ['application/json', Json::encode($body, ['o', $hints])];
    }

    /**
     * @param array<string, mixed> $query
     */
    private static function queryString(array $query): string
    {
        $pairs = [];
        foreach ($query as $key => $value) {
            if (null === $value) {
                continue;
            }
            // Integer-like keys arrive as int.
            $key = "{$key}";
            // A list is sent as the repeated parameter (`?status=a&status=b`).
            foreach (\is_array($value) ? $value : [$value] as $item) {
                if (null === $item) {
                    continue;
                }
                $pairs[] = rawurlencode($key) . '=' . rawurlencode(self::scalarString($item, $key));
            }
        }

        return [] === $pairs ? '' : '?' . implode('&', $pairs);
    }

    private static function scalarString(mixed $value, string $key): string
    {
        return match (true) {
            \is_bool($value) => $value ? 'true' : 'false',
            \is_string($value) => $value,
            \is_int($value) => (string) $value,
            \is_float($value) => Json::encode($value),
            $value instanceof \DateTimeInterface => $value->format(\DateTimeInterface::ATOM),
            $value instanceof \Stringable => (string) $value,
            default => throw new \InvalidArgumentException(\sprintf('Parameter "%s" must be a scalar value.', $key)),
        };
    }

    private function log(string $method, string $path, ?RawResponse $response, float $started, int $attempt): void
    {
        if (null === $this->logger) {
            return;
        }
        $this->logger->debug(\sprintf(
            '%s %s %s %dms%s%s',
            $method,
            $path,
            null === $response ? 'connection-error' : (string) $response->status,
            (int) round((($this->now)() - $started) * 1000),
            null === $response?->requestId ? '' : ' request_id=' . $response->requestId,
            $attempt > 0 ? ' retry=' . $attempt : '',
        ));
    }

    private static function port(?int $port, string $scheme): int
    {
        return $port ?? ('http' === $scheme ? 80 : 443);
    }
}
