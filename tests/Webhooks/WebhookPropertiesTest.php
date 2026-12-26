<?php

declare(strict_types=1);

namespace Didit\Tests\Webhooks;

use Didit\Exception\ConfigurationException;
use Didit\Exception\WebhookVerificationException;
use Didit\Webhooks\CanonicalJson;
use Didit\Webhooks\Webhook;
use PHPUnit\Framework\TestCase;

/**
 * Property-based and exhaustive boundary proofs for webhook cryptographic verification.
 *
 * @internal
 */
final class WebhookPropertiesTest extends TestCase
{
    public function testSignedObjectsPreserveUnknownFieldsAndIncludeBothWindowEndpoints(): void
    {
        for ($seed = 0; $seed < 64; ++$seed) {
            $bytes = hash('sha256', (string) $seed, true);
            $secret = 'whsec_test_' . substr(hash('sha256', 'key-' . $seed), 0, 32);
            $now = (\ord($bytes[0]) << 8) + \ord($bytes[1]);
            $window = \ord($bytes[2]);
            // A BMP scalar outside the surrogate range, encoded directly as UTF-8.
            $codePoint = 0x800 + $now % 0xD000;
            $unicode = \chr(0xE0 | ($codePoint >> 12))
                . \chr(0x80 | (($codePoint >> 6) & 0x3F))
                . \chr(0x80 | ($codePoint & 0x3F));
            $payload = [
                'timestamp' => $now,
                bin2hex($bytes) => [$unicode . "😀/\\\0\n", base64_encode($bytes), null, [$seed]],
                'nested' => ['z' => $seed + 0.25, 'a' => $unicode],
            ];
            $raw = json_encode($payload, \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_UNICODE);
            $canonical = CanonicalJson::canonicalize($raw);
            self::assertSame($canonical, CanonicalJson::canonicalize($canonical), "Canonical JSON idempotence failed on seed {$seed}");

            $rawHeaders = ['x-signature' => hash_hmac('sha256', $raw, $secret), 'x-timestamp' => (string) $now];
            $v2Headers = ['x-signature-v2' => hash_hmac('sha256', $canonical, $secret), 'x-timestamp' => (string) $now];
            $reEncoded = json_encode($payload, \JSON_THROW_ON_ERROR | \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES);
            $decoded = json_decode($reEncoded, false, 512, \JSON_THROW_ON_ERROR);
            self::assertInstanceOf(\stdClass::class, $decoded);

            foreach ([-$window, $window] as $offset) {
                self::assertSame($payload, Webhook::verify($raw, $rawHeaders, $secret, $window, now: $now + $offset)->toArray());
                self::assertSame($payload, Webhook::verify($reEncoded, $v2Headers, $secret, $window, now: $now + $offset)->toArray());
                self::assertSame($payload, Webhook::verifyParsed($decoded, $v2Headers, $secret, $window, now: $now + $offset)->toArray());
            }
            foreach ([-$window - 1, $window + 1] as $offset) {
                foreach ([$rawHeaders, $v2Headers] as $headers) {
                    try {
                        Webhook::verify($raw, $headers, $secret, $window, now: $now + $offset);
                        self::fail("Accepted out-of-window seed {$seed}");
                    } catch (WebhookVerificationException $e) {
                        self::assertSame(WebhookVerificationException::TIMESTAMP_OUT_OF_TOLERANCE, $e->reason);
                    }
                }
            }
        }
    }

    public function testEverySingleBitChangeToRawMessageDigestOrKeyIsRejected(): void
    {
        $raw = '{"timestamp":0,"extra":"é水"}';
        $secret = 'whsec_test_' . substr(hash('sha256', 'test mutation domain'), 0, 32);
        $digest = hash_hmac('sha256', $raw, $secret, true);
        self::assertSame(0, Webhook::verify($raw, ['X-Signature' => bin2hex($digest)], $secret, 0, now: 0)->timestamp);

        foreach ([$raw, $digest, $secret] as $field => $original) {
            for ($bit = 0; $bit < 8 * \strlen($original); ++$bit) {
                $changed = $original;
                $byte = intdiv($bit, 8);
                $changed[$byte] = \chr(\ord($original[$byte]) ^ (1 << ($bit % 8)));
                $headers = ['X-Signature' => bin2hex(1 === $field ? $changed : $digest)];
                try {
                    Webhook::verify(0 === $field ? $changed : $raw, $headers, 2 === $field ? $changed : $secret, 0, now: 0);
                    self::fail("Accepted mutation in field {$field}, bit {$bit}");
                } catch (WebhookVerificationException $e) {
                    if (0 === $field) {
                        self::assertContains($e->reason, [
                            WebhookVerificationException::INVALID_PAYLOAD,
                            WebhookVerificationException::INVALID_SIGNATURE,
                            WebhookVerificationException::MISSING_TIMESTAMP,
                            WebhookVerificationException::TIMESTAMP_OUT_OF_TOLERANCE,
                        ]);
                    } else {
                        self::assertSame(WebhookVerificationException::INVALID_SIGNATURE, $e->reason);
                    }
                }
            }
        }
    }

    public function testEverySingleBitChangeToCanonicalV2MessageDigestOrKeyIsRejected(): void
    {
        $raw = '{"extra":"é水","timestamp":0}';
        $canonical = CanonicalJson::canonicalize($raw);
        $secret = 'whsec_test_' . substr(hash('sha256', 'test v2 mutation domain'), 0, 32);
        $digest = hash_hmac('sha256', $canonical, $secret, true);
        $decoded = json_decode($raw, false, 512, \JSON_THROW_ON_ERROR);

        self::assertSame('X-Signature-V2', Webhook::verify($raw, ['X-Signature-V2' => bin2hex($digest)], $secret, 0, now: 0)->verifiedWith());
        self::assertSame('X-Signature-V2', Webhook::verifyParsed($decoded, ['X-Signature-V2' => bin2hex($digest)], $secret, 0, now: 0)->verifiedWith());

        foreach ([$raw, $digest, $secret] as $field => $original) {
            for ($bit = 0; $bit < 8 * \strlen($original); ++$bit) {
                $changed = $original;
                $byte = intdiv($bit, 8);
                $changed[$byte] = \chr(\ord($original[$byte]) ^ (1 << ($bit % 8)));
                $headers = ['X-Signature-V2' => bin2hex(1 === $field ? $changed : $digest)];
                $candidateSecret = 2 === $field ? $changed : $secret;
                try {
                    Webhook::verify(0 === $field ? $changed : $raw, $headers, $candidateSecret, 0, now: 0);
                    self::fail("Accepted V2 mutation in field {$field}, bit {$bit}");
                } catch (WebhookVerificationException $e) {
                    if (0 === $field) {
                        self::assertContains($e->reason, [
                            WebhookVerificationException::INVALID_PAYLOAD,
                            WebhookVerificationException::INVALID_SIGNATURE,
                            WebhookVerificationException::MISSING_TIMESTAMP,
                            WebhookVerificationException::TIMESTAMP_OUT_OF_TOLERANCE,
                        ]);
                    } else {
                        self::assertSame(WebhookVerificationException::INVALID_SIGNATURE, $e->reason);
                    }
                }
                if (0 !== $field) {
                    try {
                        Webhook::verifyParsed($decoded, $headers, $candidateSecret, 0, now: 0);
                        self::fail("Accepted verifyParsed V2 mutation in field {$field}, bit {$bit}");
                    } catch (WebhookVerificationException $e) {
                        self::assertSame(WebhookVerificationException::INVALID_SIGNATURE, $e->reason);
                    }
                }
            }
        }
    }

    public function testTimestampBoundaryHandlesExtreme64BitIntegersAndClockSkew(): void
    {
        $secret = 'whsec_test_extreme_boundaries';
        $cases = [
            // [now, timestamp, tolerance, accepted]
            [0, \PHP_INT_MIN, \PHP_INT_MAX, false],
            [\PHP_INT_MAX, -1, \PHP_INT_MAX, false],
            [\PHP_INT_MIN, \PHP_INT_MAX, \PHP_INT_MAX, false],
            [\PHP_INT_MAX, 0, \PHP_INT_MAX, true],
            [0, \PHP_INT_MAX, \PHP_INT_MAX, true],
            [\PHP_INT_MIN, \PHP_INT_MIN, 0, true],
            [\PHP_INT_MAX, \PHP_INT_MAX, 0, true],
            [-10, -100, 90, true],
            [-10, -101, 90, false],
            [-100, -10, 90, true],
            [-101, -10, 90, false],
        ];

        foreach ($cases as [$now, $timestamp, $tolerance, $accepted]) {
            $raw = '{"timestamp":' . $timestamp . '}';
            $headers = [
                'X-Signature' => hash_hmac('sha256', $raw, $secret),
                'X-Timestamp' => (string) $timestamp,
            ];
            if ($accepted) {
                $event = Webhook::verify($raw, $headers, $secret, $tolerance, now: $now);
                self::assertSame($timestamp, $event->timestamp);
            } else {
                try {
                    Webhook::verify($raw, $headers, $secret, $tolerance, now: $now);
                    self::fail("Accepted out-of-tolerance boundary now={$now}, ts={$timestamp}, tol={$tolerance}");
                } catch (WebhookVerificationException $e) {
                    self::assertSame(WebhookVerificationException::TIMESTAMP_OUT_OF_TOLERANCE, $e->reason);
                }
            }
        }

        foreach ([-1, -300, \PHP_INT_MIN] as $negativeTolerance) {
            try {
                Webhook::verify('{"timestamp":0}', ['X-Signature' => hash_hmac('sha256', '{"timestamp":0}', $secret)], $secret, $negativeTolerance, now: 0);
                self::fail("Accepted negative tolerance {$negativeTolerance}");
            } catch (ConfigurationException $e) {
                self::assertStringContainsString('tolerance', $e->getMessage());
            }
        }
    }

    public function testMalformedHeadersAndSignaturesAreAlwaysRejected(): void
    {
        $secret = 'whsec_test_malformed_headers';
        $raw = '{"timestamp":1760702400,"webhook_type":"status.updated"}';
        $validSig = hash_hmac('sha256', $raw, $secret);

        foreach (['1760702401', '1760702400.0', '01760702400', '+1760702400', '0x68f22000', 'abc', '-1760702400'] as $badTs) {
            try {
                Webhook::verify($raw, ['X-Signature' => $validSig, 'X-Timestamp' => $badTs], $secret, 300, now: 1760702400);
                self::fail("Accepted malformed X-Timestamp {$badTs}");
            } catch (WebhookVerificationException $e) {
                self::assertSame(WebhookVerificationException::TIMESTAMP_MISMATCH, $e->reason);
            }
        }

        $badSignatures = [
            strtoupper($validSig),
            substr($validSig, 0, 63),
            $validSig . 'a',
            'sha256=' . $validSig,
            str_repeat('g', 64),
            substr($validSig, 0, 32) . "\n" . substr($validSig, 32),
            substr($validSig, 0, 32) . ' ' . substr($validSig, 32),
        ];
        foreach ($badSignatures as $badSig) {
            foreach (['X-Signature', 'X-Signature-V2'] as $headerName) {
                try {
                    Webhook::verify($raw, [$headerName => $badSig, 'X-Timestamp' => '1760702400'], $secret, 300, now: 1760702400);
                    self::fail("Accepted malformed {$headerName}");
                } catch (WebhookVerificationException $e) {
                    self::assertSame(WebhookVerificationException::INVALID_SIGNATURE, $e->reason);
                }
            }
        }
    }
}
