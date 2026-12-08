<?php

declare(strict_types=1);

namespace Didit\Tests\Webhooks;

use Didit\Exception\WebhookVerificationException;
use Didit\Webhooks\Webhook;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class WebhookPropertiesTest extends TestCase
{
    public function testSignedObjectsPreserveUnknownFieldsAndIncludeBothWindowEndpoints(): void
    {
        for ($seed = 0; $seed < 64; ++$seed) {
            $bytes = hash('sha256', (string) $seed, true);
            $secret = hash('sha256', 'key-' . $seed, true);
            $now = (\ord($bytes[0]) << 8) + \ord($bytes[1]);
            $window = \ord($bytes[2]);
            // A BMP scalar outside the surrogate range, encoded directly as UTF-8.
            $codePoint = 0x800 + $now % 0xD000;
            $unicode = \chr(0xE0 | ($codePoint >> 12))
                . \chr(0x80 | (($codePoint >> 6) & 0x3F))
                . \chr(0x80 | ($codePoint & 0x3F));
            $payload = ['timestamp' => $now, bin2hex($bytes) => [$unicode . "😀\0\n", base64_encode($bytes), null, [$seed]]];
            $raw = json_encode($payload, \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_UNICODE);
            $headers = ['x-signature' => hash_hmac('sha256', $raw, $secret), 'x-timestamp' => (string) $now];
            foreach ([-$window, $window] as $offset) {
                self::assertSame($payload, Webhook::verify($raw, $headers, $secret, $window, now: $now + $offset)->toArray());
            }
            foreach ([-$window - 1, $window + 1] as $offset) {
                try {
                    Webhook::verify($raw, $headers, $secret, $window, now: $now + $offset);
                    self::fail("Accepted out-of-window seed {$seed}");
                } catch (WebhookVerificationException $e) {
                    self::assertSame(WebhookVerificationException::TIMESTAMP_OUT_OF_TOLERANCE, $e->reason);
                }
            }
        }
    }

    public function testEverySingleBitChangeToRawMessageDigestOrKeyIsRejected(): void
    {
        $raw = '{"timestamp":0,"extra":"é水"}';
        $secret = hash('sha256', 'test mutation domain', true);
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
}
