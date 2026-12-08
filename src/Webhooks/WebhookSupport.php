<?php

declare(strict_types=1);

namespace Didit\Webhooks;

use Didit\Exception\ConfigurationException;
use Psr\Http\Message\MessageInterface;

/**
 * @internal helpers shared by {@see Webhook} and {@see AlertWebhook}; not part of the public API
 */
final class WebhookSupport
{
    private function __construct()
    {
    }

    /**
     * @param string|array<mixed> $secret
     *
     * @return list<string>
     */
    public static function secrets(string|array $secret): array
    {
        $secrets = \is_string($secret) ? [$secret] : array_values($secret);
        if ([] === $secrets) {
            throw new ConfigurationException('No webhook secret given: pass the destination\'s secret, or a list of secrets during a rotation.');
        }
        $out = [];
        foreach ($secrets as $value) {
            if (!\is_string($value) || '' === $value) {
                throw new ConfigurationException('A webhook secret is empty or not a string: pass the destination\'s secret from the Didit Console or the webhooks API.');
            }
            $out[] = $value;
        }

        return $out;
    }

    public static function checkTolerance(int $tolerance): void
    {
        if ($tolerance < 0) {
            throw new ConfigurationException('The webhook timestamp tolerance must be zero or more seconds.');
        }
    }

    /**
     * The well-formed values of a signature header: 64 lowercase hex
     * characters each. Anything else can never match and is not compared.
     *
     * @param array<string, list<string>> $headers
     *
     * @return list<string>
     */
    public static function signatureCandidates(array $headers, string $name): array
    {
        $candidates = [];
        foreach (self::headerValues($headers, $name) as $value) {
            foreach (explode(',', $value) as $part) {
                $part = trim($part, " \t");
                if (64 === \strlen($part) && 64 === strspn($part, '0123456789abcdef')) {
                    $candidates[] = $part;
                }
            }
        }

        return $candidates;
    }

    /**
     * Header values by lower-case name, from an array in any common shape or a
     * PSR-7 message.
     *
     * @param array<mixed>|MessageInterface $headers
     *
     * @return array<string, list<string>>
     */
    public static function normalizeHeaders(array|MessageInterface $headers): array
    {
        $source = $headers instanceof MessageInterface ? $headers->getHeaders() : $headers;
        $out = [];
        foreach ($source as $name => $values) {
            $key = self::lowerAscii(trim((string) $name));
            foreach (\is_array($values) ? $values : [$values] as $value) {
                if (\is_int($value)) {
                    $value = (string) $value;
                }
                if (\is_string($value)) {
                    $out[$key][] = $value;
                }
            }
        }

        return $out;
    }

    /**
     * The non-empty, trimmed values of a header.
     *
     * @param array<string, list<string>> $headers
     *
     * @return list<string>
     */
    public static function headerValues(array $headers, string $name): array
    {
        $values = [];
        foreach ($headers[self::lowerAscii($name)] ?? [] as $value) {
            $value = trim($value, " \t");
            if ('' !== $value) {
                $values[] = $value;
            }
        }

        return $values;
    }

    /**
     * Lower-cases ASCII letters only, whatever the locale.
     */
    public static function lowerAscii(string $value): string
    {
        return strtr($value, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz');
    }
}
