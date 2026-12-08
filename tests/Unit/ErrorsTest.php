<?php

declare(strict_types=1);

namespace Didit\Tests\Unit;

use Didit\DiditClient;
use Didit\Exception\ApiConnectionException;
use Didit\Exception\ApiStatusException;
use Didit\Exception\ApiTimeoutException;
use Didit\Exception\AuthenticationException;
use Didit\Exception\BadRequestException;
use Didit\Exception\ConfigurationException;
use Didit\Exception\ConflictException;
use Didit\Exception\InternalServerException;
use Didit\Exception\NotFoundException;
use Didit\Exception\PermissionDeniedException;
use Didit\Exception\RateLimitException;
use Didit\Exception\UnprocessableEntityException;
use Didit\Tests\Support\GuzzleErrors;
use Didit\Tests\Support\MockHttpClient;
use Didit\Tests\Support\TestClient;
use Didit\Types\SessionDecision;
use Didit\Webhooks\Event;
use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Request;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Message\RequestInterface;

/**
 * Status errors, transport errors and redaction (DESIGN sections 6 and 7).
 *
 * @internal
 */
final class ErrorsTest extends TestCase
{
    private const URL = 'https://verification.didit.me/v3/session/abc/decision/';

    private TestClient $support;

    protected function setUp(): void
    {
        $this->support = new TestClient();
    }

    /**
     * @return iterable<string, array{int, class-string<ApiStatusException>}>
     */
    public static function statuses(): iterable
    {
        yield '400' => [400, BadRequestException::class];
        yield '401' => [401, AuthenticationException::class];
        yield '403' => [403, PermissionDeniedException::class];
        yield '404' => [404, NotFoundException::class];
        yield '409' => [409, ConflictException::class];
        yield '422' => [422, UnprocessableEntityException::class];
        yield '429' => [429, RateLimitException::class];
        yield '500' => [500, InternalServerException::class];
        yield '502' => [502, InternalServerException::class];
        yield '503' => [503, InternalServerException::class];
        yield '504' => [504, InternalServerException::class];
        yield '418' => [418, ApiStatusException::class];
        yield '405' => [405, ApiStatusException::class];
        yield '302 is never followed' => [302, ApiStatusException::class];
    }

    /**
     * @param class-string<ApiStatusException> $class
     */
    #[DataProvider('statuses')]
    public function testEveryStatusMapsToItsException(int $status, string $class): void
    {
        $this->support->http->queueJson($status, ['detail' => 'Something failed.'], ['X-Request-Id' => 'req_status_1', 'Location' => 'https://elsewhere.example.com/']);

        $e = self::statusError(fn () => $this->client()->sessions->retrieveDecision('abc'));

        self::assertSame($class, $e::class);
        self::assertSame($status, $e->status);
        self::assertSame($status, $e->getCode());
        self::assertSame(['detail' => 'Something failed.'], $e->body);
        self::assertSame('req_status_1', $e->requestId);
        self::assertSame($status, $e->response->status);
        self::assertSame('GET', $e->response->method);
        self::assertSame('/v3/session/abc/decision/', $e->response->path);
        self::assertStringStartsWith(\sprintf('HTTP %d ', $status), $e->getMessage());
        self::assertStringContainsString(': Something failed. (request id req_status_1)', $e->getMessage());
        self::assertCount(1, $this->support->http->requests, 'one request, no retry and no redirect');
    }

    public function testRawTextBodyIsKeptAsString(): void
    {
        $this->support->http->queue(502, "  <html>upstream unavailable</html>\n", ['Content-Type' => 'text/html']);

        $e = self::statusError(fn () => $this->client()->sessions->retrieveDecision('abc'));

        self::assertInstanceOf(InternalServerException::class, $e);
        self::assertSame("  <html>upstream unavailable</html>\n", $e->body);
        self::assertSame('HTTP 502 Bad Gateway: <html>upstream unavailable</html>', $e->getMessage());
        self::assertNull($e->requestId);
    }

    public function testTruncatedJsonWithAnEscapedCredentialOmitsUndecodableDetail(): void
    {
        $token = bin2hex(random_bytes(8));
        $key = 'test/' . $token . '/é';
        $client = $this->support->client(TestClient::options(apiKey: $key));
        $body = json_encode(['detail' => $key, 'extra' => 'text'], \JSON_THROW_ON_ERROR);
        $firstCut = \strlen('{"detail":') + \strlen(json_encode($key, \JSON_THROW_ON_ERROR));
        for ($length = $firstCut; $length < \strlen($body); ++$length) {
            $this->support->http->queue(400, substr($body, 0, $length));
            $e = self::statusError(static fn () => $client->sessions->retrieveDecision('abc'));
            self::assertInstanceOf(BadRequestException::class, $e);
            self::assertSame('HTTP 400 Bad Request', $e->getMessage());
            self::assertStringNotContainsString($token, $e->getMessage());
        }

        // Spellings PHP's json_encode() never produces: escaped slash + uppercase \u00E9,
        // ASCII \uXXXX escape, and malformed application/json with a non-brace prefix.
        $nonPhpSpellings = [
            ['{"detail":"test\\/' . $token . '\\/\\u00E9"', []],
            ['{"detail":"\\u0074est\\/' . $token . '\\/\\u00E9"', []],
            ['error: {"detail":"test\\/' . $token . '\\/\\u00E9"', ['Content-Type' => 'application/json; charset=utf-8']],
        ];
        foreach ($nonPhpSpellings as [$rawBody, $headers]) {
            $this->support->http->queue(400, $rawBody, $headers);
            $e = self::statusError(static fn () => $client->sessions->retrieveDecision('abc'));
            self::assertInstanceOf(BadRequestException::class, $e);
            self::assertSame('HTTP 400 Bad Request', $e->getMessage());
            self::assertStringNotContainsString($token, $e->getMessage());
            self::assertStringNotContainsString('00E9', $e->getMessage());
        }
    }

    public function testMalformedAndBinaryErrorBodiesProduceTypedExceptionsWithoutLeakingSecrets(): void
    {
        $token = bin2hex(random_bytes(8));
        $key = 'didit_secret_' . $token . '/é';
        $escapedKey = substr(json_encode($key, \JSON_THROW_ON_ERROR), 1, -1);
        $uppercaseEscapedKey = 'didit_secret_' . $token . '\\/\\u00E9';
        $client = $this->support->client(TestClient::options(apiKey: $key, maxRetries: 0));
        $statusMap = [
            400 => BadRequestException::class,
            401 => AuthenticationException::class,
            403 => PermissionDeniedException::class,
            404 => NotFoundException::class,
            409 => ConflictException::class,
            422 => UnprocessableEntityException::class,
            429 => RateLimitException::class,
            500 => InternalServerException::class,
            502 => InternalServerException::class,
            503 => InternalServerException::class,
        ];
        $malformedBodies = [
            ['{"detail":"' . $key . '"', false],
            ['{"detail":"' . $escapedKey . '"', false],
            ['{"detail":"' . $uppercaseEscapedKey . '"', false],
            ["\xff\xfe" . $key . "\x00truncated", true],
            ['<html><body>' . str_repeat('x', 475) . $key . '</body></html>', true],
            ['{"nested":{"secret":"' . $key . '"}}', true],
        ];
        foreach ($statusMap as $status => $expectedClass) {
            foreach ($malformedBodies as [$rawBody, $expectsRedactedDetail]) {
                $this->support->http->queue($status, $rawBody);
                $e = self::statusError(static fn () => $client->sessions->retrieveDecision('abc'));
                self::assertSame($expectedClass, $e::class, "status {$status}");
                self::assertStringNotContainsString($key, $e->getMessage());
                self::assertStringNotContainsString($escapedKey, $e->getMessage());
                self::assertStringNotContainsString($uppercaseEscapedKey, $e->getMessage());
                self::assertStringNotContainsString($token, $e->getMessage());
                if ($expectsRedactedDetail) {
                    self::assertStringContainsString('[redacted]', $e->getMessage());
                } else {
                    self::assertStringNotContainsString('detail', $e->getMessage());
                }
            }
        }
    }

    public function testArbitraryUnknownFieldsAndWrongTypesNeverCrashModelDeserialization(): void
    {
        for ($seed = 0; $seed < 64; ++$seed) {
            $hex = hash('sha256', 'model-seed-' . $seed);
            $unknownKey = 'future_' . substr($hex, 0, 12);
            $unicodeKey = 'clé_' . $seed;
            $payload = [
                'session_id' => 0 === $seed % 2 ? 'sess-' . $seed : ['unexpected' => $seed],
                'status' => 'FutureStatus_' . $seed,
                'session_number' => 0 === $seed % 3 ? $seed : 'not-an-int',
                'created_at' => 0 === $seed % 4 ? 'not-a-date' : '2026-12-08T00:00:00Z',
                'webhook_type' => 'future.event.' . $seed,
                'timestamp' => $seed,
                $unknownKey => ['nested' => [$seed, null, true, 'é😀']],
                $unicodeKey => $hex,
            ];

            $decision = SessionDecision::fromArray($payload);
            self::assertSame($payload, $decision->toArray());
            self::assertTrue($decision->has($unknownKey));
            self::assertSame($payload[$unknownKey], $decision->get($unknownKey));
            self::assertSame($hex, $decision[$unicodeKey]);
            self::assertSame('FutureStatus_' . $seed, $decision->status);

            $event = Event::fromPayload($payload);
            self::assertSame($payload, $event->toArray());
            self::assertTrue($event->has($unknownKey));
            self::assertSame($hex, $event->get($unicodeKey));
        }
    }

    public function testEmptyBodyIsNull(): void
    {
        $this->support->http->queue(404);

        $e = self::statusError(fn () => $this->client()->sessions->retrieveDecision('abc'));

        self::assertNull($e->body);
        self::assertSame('HTTP 404 Not Found', $e->getMessage());
    }

    public function testLargeIntegersInTheBodyStayExact(): void
    {
        $this->support->http->queue(400, '{"detail":"bad","id":12345678901234567890123}', ['Content-Type' => 'application/json']);

        $e = self::statusError(fn () => $this->client()->sessions->retrieveDecision('abc'));

        self::assertSame(['detail' => 'bad', 'id' => '12345678901234567890123'], $e->body);
    }

    public function testHeadersAreExposedWithLowerCaseNames(): void
    {
        $this->support->http->queueJson(409, ['detail' => 'Duplicate.'], ['X-Request-Id' => 'req_h', 'X-Custom-Header' => 'v1']);

        $e = self::statusError(fn () => $this->client()->sessions->retrieveDecision('abc'));

        self::assertSame(['req_h'], $e->headers['x-request-id']);
        self::assertSame(['v1'], $e->headers['x-custom-header']);
        self::assertSame(['application/json'], $e->headers['content-type']);
        self::assertSame('v1', $e->response->header('X-CUSTOM-HEADER'));
        self::assertArrayNotHasKey('X-Request-Id', $e->headers);
    }

    /**
     * @return iterable<string, array{mixed, string}>
     */
    public static function messageBodies(): iterable
    {
        yield 'detail' => [['detail' => 'Session not found.'], 'Session not found.'];
        yield 'error' => [['error' => 'invalid_request'], 'invalid_request'];
        yield 'message' => [['message' => 'Quota exceeded.'], 'Quota exceeded.'];
        yield 'error_description' => [['error_description' => 'Token expired.'], 'Token expired.'];
        yield 'detail wins over message' => [['message' => 'second', 'detail' => 'first'], 'first'];
        yield 'empty detail falls through' => [['detail' => '', 'error' => 'used'], 'used'];
        yield 'field errors are encoded' => [['workflow_id' => ['This field is required.']], '{"workflow_id":["This field is required."]}'];
        yield 'non-string detail is encoded' => [['detail' => ['code' => 7]], '{"detail":{"code":7}}'];
    }

    #[DataProvider('messageBodies')]
    public function testMessageUsesTheBodyDetail(mixed $body, string $detail): void
    {
        $this->support->http->queue(400, json_encode($body, \JSON_THROW_ON_ERROR), ['Content-Type' => 'application/json', 'X-Request-Id' => 'req_m']);

        $e = self::statusError(fn () => $this->client()->sessions->retrieveDecision('abc'));

        self::assertSame('HTTP 400 Bad Request: ' . $detail . ' (request id req_m)', $e->getMessage());
        self::assertSame($body, $e->body);
    }

    public function testLongDetailsAreTruncated(): void
    {
        $this->support->http->queueJson(400, ['detail' => str_repeat('a', 600)]);

        $e = self::statusError(fn () => $this->client()->sessions->retrieveDecision('abc'));

        self::assertSame('HTTP 400 Bad Request: ' . str_repeat('a', 500) . '...', $e->getMessage());
        self::assertIsArray($e->body);
        self::assertSame(str_repeat('a', 600), $e->body['detail'], 'the body itself is not truncated');
    }

    public function testLongTextBodiesAreTruncated(): void
    {
        $this->support->http->queue(500, str_repeat('b', 501), ['Content-Type' => 'text/plain']);

        $e = self::statusError(fn () => $this->client()->sessions->retrieveDecision('abc'));

        self::assertSame('HTTP 500 Internal Server Error: ' . str_repeat('b', 500) . '...', $e->getMessage());
    }

    public function testApiKeyIsNeverInStatusErrorMessages(): void
    {
        foreach ([400, 401, 403, 404, 429, 500] as $status) {
            $this->support->http->queueJson($status, ['detail' => 'Invalid or missing API key.'], ['X-Request-Id' => 'req_k']);
            $e = self::statusError(fn () => $this->client()->sessions->retrieveDecision('abc'));

            self::assertStringNotContainsString(TestClient::API_KEY, $e->getMessage());
            self::assertStringNotContainsString(TestClient::API_KEY, (string) $e);
            self::assertStringNotContainsString(TestClient::API_KEY, print_r($e->body, true));
        }
    }

    public function testApiKeyEchoedByTheServerIsNotInTheMessage(): void
    {
        $this->support->http->queueJson(401, ['detail' => 'Invalid API key ' . TestClient::API_KEY . '.']);

        $e = self::statusError(fn () => $this->client()->sessions->retrieveDecision('abc'));

        self::assertSame('HTTP 401 Unauthorized: Invalid API key [redacted].', $e->getMessage());
        self::assertStringNotContainsString(TestClient::API_KEY, (string) $e);
    }

    public function testConfigurationErrorsNeverContainTheApiKey(): void
    {
        $client = $this->support->client(TestClient::options(organizationId: null));

        try {
            $client->cases->list();
            self::fail('no exception');
        } catch (ConfigurationException $e) {
            self::assertStringNotContainsString(TestClient::API_KEY, (string) $e);
        }
    }

    public function testClientDebugOutputNeverContainsTheApiKey(): void
    {
        $client = $this->constructedClient();

        ob_start();
        var_dump($client);
        $dump = (string) ob_get_clean();

        foreach ([print_r($client, true), $dump] as $output) {
            self::assertStringNotContainsString(TestClient::API_KEY, $output);
            self::assertStringNotContainsString(TestClient::ACCOUNT_TOKEN, $output);
            self::assertStringContainsString('[redacted]', $output);
        }
    }

    public function testClientVarExportNeverContainsTheApiKey(): void
    {
        $exported = var_export($this->constructedClient(), true);

        self::assertStringNotContainsString(TestClient::API_KEY, $exported);
        self::assertStringNotContainsString(TestClient::ACCOUNT_TOKEN, $exported);
    }

    /**
     * @return iterable<string, array{\Throwable, class-string<ApiConnectionException>, bool}>
     */
    public static function transportErrors(): iterable
    {
        $request = new Request('GET', self::URL);
        yield 'guzzle errno 6 resolve' => [
            GuzzleErrors::connect('cURL error 6: Could not resolve host: verification.didit.me', $request, 6, 'Could not resolve host: verification.didit.me'),
            ApiConnectionException::class,
            false,
        ];
        yield 'guzzle errno 7 connect' => [
            GuzzleErrors::connect('cURL error 7: Failed to connect to verification.didit.me port 443', $request, 7, 'Failed to connect to verification.didit.me port 443: Connection refused'),
            ApiConnectionException::class,
            false,
        ];
        yield 'guzzle errno 35 tls' => [
            GuzzleErrors::connect('cURL error 35: SSL connect error', $request, 35, 'SSL connect error'),
            ApiConnectionException::class,
            false,
        ];
        yield 'guzzle errno 28 read timeout' => [
            GuzzleErrors::connect('cURL error 28: Operation timed out after 60001 milliseconds with 0 bytes received', $request, 28, 'Operation timed out after 60001 milliseconds with 0 bytes received'),
            ApiTimeoutException::class,
            true,
        ];
        yield 'guzzle errno 28 connect timeout' => [
            GuzzleErrors::connect('cURL error 28: Connection timed out after 10001 milliseconds', $request, 28, 'Connection timed out after 10001 milliseconds'),
            ApiTimeoutException::class,
            false,
        ];
        yield 'guzzle errno 52 empty reply' => [
            GuzzleErrors::connect('cURL error 52: Empty reply from server', $request, 52, 'Empty reply from server'),
            ApiConnectionException::class,
            true,
        ];
        yield 'guzzle request exception errno 56 reset' => [
            GuzzleErrors::request('cURL error 56: Recv failure: Connection reset by peer', $request, 56, 'Recv failure: Connection reset by peer'),
            ApiConnectionException::class,
            true,
        ];
        yield 'psr-18 resolve failure' => [self::networkError('Could not resolve host: verification.didit.me'), ApiConnectionException::class, false];
        yield 'psr-18 connection refused' => [self::networkError('Connection refused for URI ' . self::URL), ApiConnectionException::class, false];
        yield 'psr-18 connection reset' => [self::networkError('Connection reset by peer'), ApiConnectionException::class, true];
        yield 'psr-18 idle timeout' => [self::networkError('Idle timeout reached for "' . self::URL . '".'), ApiTimeoutException::class, true];
    }

    /**
     * @param class-string<ApiConnectionException> $class
     */
    #[DataProvider('transportErrors')]
    public function testTransportFailuresBecomeConnectionErrors(\Throwable $failure, string $class, bool $mayHaveReachedServer): void
    {
        $this->support->http->queueException($failure);

        try {
            $this->client()->sessions->retrieveDecision('abc');
            self::fail('no exception');
        } catch (ApiConnectionException $e) {
            self::assertSame($class, $e::class);
            self::assertSame($mayHaveReachedServer, $e->mayHaveReachedServer);
            self::assertSame($failure, $e->getPrevious());
            self::assertStringStartsWith(ApiTimeoutException::class === $class ? 'Request timed out: ' : 'Connection error: ', $e->getMessage());
            self::assertStringNotContainsString(TestClient::API_KEY, (string) $e);
        }
        self::assertCount(1, $this->support->http->requests);
    }

    public function testUrlsInTransportErrorsAreSanitised(): void
    {
        $this->support->http->queueException(self::networkError('Failed to connect to https://user:s3cret@verification.didit.me/v3/sessions/?vendor_data=alice&x=1 and "http://verification.didit.me/v3/sessions/?search=bob"'));

        try {
            $this->client()->sessions->retrieveDecision('abc');
            self::fail('no exception');
        } catch (ApiConnectionException $e) {
            self::assertSame('Connection error: Failed to connect to <url> and "<url>"', $e->getMessage());
        }
    }

    public function testUrlSanitisingKeepsTheSurroundingText(): void
    {
        $this->support->http->queueException(self::networkError('TLS failure (see https://curl.se/libcurl/c/libcurl-errors.html) for <https://verification.didit.me/v3/x/>'));

        try {
            $this->client()->sessions->retrieveDecision('abc');
            self::fail('no exception');
        } catch (ApiConnectionException $e) {
            self::assertSame('Connection error: TLS failure (see <url>) for <<url>>', $e->getMessage());
        }
    }

    public function testCredentialsCannotBeSerialized(): void
    {
        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('Didit credentials cannot be serialized.');

        serialize(TestClient::options());
    }

    public function testLongTransportMessagesAreTruncated(): void
    {
        $this->support->http->queueException(self::networkError('Connection reset by peer ' . str_repeat('z', 400)));

        try {
            $this->client()->sessions->retrieveDecision('abc');
            self::fail('no exception');
        } catch (ApiConnectionException $e) {
            $expected = substr('Connection reset by peer ' . str_repeat('z', 400), 0, 300) . '...';
            self::assertSame('Connection error: ' . $expected, $e->getMessage());
        }
    }

    public function testNonTransportExceptionsFromTheHttpClientAreNotWrapped(): void
    {
        $this->support->http->queueException(new \LogicException('programming error'));

        $this->expectException(\LogicException::class);
        $this->client()->sessions->retrieveDecision('abc');
    }

    private function client(): DiditClient
    {
        return $this->support->client(TestClient::options(maxRetries: 0));
    }

    private function constructedClient(): DiditClient
    {
        return new DiditClient(
            apiKey: TestClient::API_KEY,
            accountToken: TestClient::ACCOUNT_TOKEN,
            httpClient: new MockHttpClient(),
            requestFactory: new HttpFactory(),
            streamFactory: new HttpFactory(),
        );
    }

    /**
     * @param \Closure(): mixed $call
     */
    private static function statusError(\Closure $call): ApiStatusException
    {
        try {
            $call();
        } catch (ApiStatusException $e) {
            return $e;
        }

        self::fail('No ApiStatusException was thrown.');
    }

    private static function networkError(string $message): NetworkExceptionInterface
    {
        return new class($message) extends \RuntimeException implements NetworkExceptionInterface {
            public function getRequest(): RequestInterface
            {
                return new Request('GET', 'https://verification.didit.me/v3/sessions/');
            }
        };
    }
}
