<?php

declare(strict_types=1);

namespace Didit\Webhooks;

use Didit\Exception\ConfigurationException;
use Didit\Exception\WebhookVerificationException;
use Psr\Http\Message\MessageInterface;

/**
 * Verifies Didit alert webhook deliveries (DESIGN.md section 9.5) and returns
 * them as typed alerts. No client, network or framework is needed.
 *
 * ```php
 * $alert = AlertWebhook::verify($rawBody, getallheaders(), $alertSecret);
 * if ($alert instanceof Alerts\ServiceDegradedAlert) {
 *     // page the on-call engineer
 * }
 * ```
 *
 * Alert webhooks are not signed like verification webhooks, so
 * {@see Webhook::verify()} does not accept them and this class accepts nothing
 * else. Rules, in order:
 * 1. `X-Timestamp`, exactly as received, must be unix seconds (ASCII digits
 *    only) within `$tolerance` seconds of now.
 * 2. `X-Signature-V2`, exactly as received, must be 64 lowercase hex
 *    characters equal to the HMAC-SHA256 of `X-Timestamp`, a period and the
 *    raw body, keyed with the destination's full signing secret (including
 *    its `whsec_` prefix), compared in constant time.
 * 3. Only then is the body parsed; it must be a JSON object with a string
 *    `webhook_type`.
 */
final class AlertWebhook
{
    public const HEADER_SIGNATURE_V2 = 'X-Signature-V2';

    public const HEADER_TIMESTAMP = 'X-Timestamp';

    /** Default maximum distance in seconds between `X-Timestamp` and now: the documented five minutes. */
    public const DEFAULT_TOLERANCE = 300;

    private function __construct()
    {
    }

    /**
     * Verifies an alert delivery from its raw body and returns the typed alert.
     *
     * `$headers` takes the request headers with names in any case: the
     * `getallheaders()` array, Laravel or Symfony `$request->headers->all()`,
     * or any PSR-7 request. `$secret` is the Alert webhook destination's
     * signing secret, exactly as Didit showed it, or a list of secrets while
     * you deploy a rotated one. `$tolerance` is the largest accepted distance
     * in seconds between `X-Timestamp` and `$now` (the current unix time
     * unless given).
     *
     * @param string $rawBody the request body exactly as received
     * @param array<string, string|list<string>>|MessageInterface $headers
     * @param string|array<string> $secret
     *
     * @return Alert<Alerts\AlertData>
     *
     * @throws WebhookVerificationException when the delivery fails verification; `reason` says why
     * @throws ConfigurationException when the secret is empty or the tolerance negative
     */
    public static function verify(
        string $rawBody,
        array|MessageInterface $headers,
        string|array $secret,
        int $tolerance = self::DEFAULT_TOLERANCE,
        ?int $now = null,
    ): Alert {
        $secrets = WebhookSupport::secrets($secret);
        WebhookSupport::checkTolerance($tolerance);
        $headerValues = WebhookSupport::normalizeHeaders($headers);

        // Both headers are checked exactly as received: no trimming, no
        // comma-separated lists, and a repeated header is rejected.
        $timestamps = $headerValues[WebhookSupport::lowerAscii(self::HEADER_TIMESTAMP)] ?? [];
        $timestamp = 1 === \count($timestamps) ? $timestamps[0] : null;
        if (null === $timestamp || 1 !== preg_match('/^[0-9]+$/D', $timestamp)) {
            throw new WebhookVerificationException(
                WebhookVerificationException::MISSING_TIMESTAMP,
                'The alert has no X-Timestamp header in unix seconds.',
            );
        }
        $now ??= time();
        if (!self::withinTolerance($timestamp, $now, $tolerance)) {
            throw new WebhookVerificationException(
                WebhookVerificationException::TIMESTAMP_OUT_OF_TOLERANCE,
                \sprintf('The alert\'s X-Timestamp is more than %d seconds away from now: a delayed or replayed delivery, or a server clock that is off.', $tolerance),
            );
        }

        // Counted as received: an empty value next to a valid one is a
        // repeated header, not a single signature.
        $signatures = $headerValues[WebhookSupport::lowerAscii(self::HEADER_SIGNATURE_V2)] ?? [];
        if ([] === array_filter($signatures, static fn (string $value): bool => '' !== $value)) {
            throw new WebhookVerificationException(
                WebhookVerificationException::MISSING_SIGNATURE,
                'The alert has no X-Signature-V2 header.',
            );
        }
        $invalid = new WebhookVerificationException(
            WebhookVerificationException::INVALID_SIGNATURE,
            'The alert\'s X-Signature-V2 does not match the secret: check that it is the Alert webhook destination\'s full secret, including "whsec_", and that the body reaches verifyAlert() unmodified.',
        );
        if (1 !== \count($signatures) || 1 !== preg_match('/^[0-9a-f]{64}$/D', $signatures[0])) {
            throw $invalid;
        }
        $signature = $signatures[0];

        $matched = false;
        foreach ($secrets as $key) {
            // Streamed into the HMAC, so the body is never copied.
            $context = hash_init('sha256', \HASH_HMAC, $key);
            hash_update($context, $timestamp . '.');
            hash_update($context, $rawBody);
            if (hash_equals(hash_final($context), $signature)) {
                $matched = true;
            }
        }
        if (!$matched) {
            throw $invalid;
        }

        // Decoded once, keeping large numbers lossless, for the alert itself.
        // The JSON type of each top-level value is read from the verified
        // bytes, because the decoded array cannot tell it: an empty object and
        // an empty list are both `[]`, and a number too large for an integer
        // becomes a string.
        try {
            $payload = json_decode($rawBody, true, 512, \JSON_THROW_ON_ERROR | \JSON_BIGINT_AS_STRING);
        } catch (\JsonException) {
            $payload = null;
        }
        $types = \is_array($payload) ? self::topLevelTypes($rawBody) : null;
        if (null === $types || 'string' !== ($types['webhook_type'] ?? null)) {
            throw new WebhookVerificationException(
                WebhookVerificationException::INVALID_PAYLOAD,
                'The alert body is not a JSON object with a string webhook_type.',
            );
        }

        $notObjects = [];
        foreach (Alert::OBJECT_FIELDS as $field) {
            if (isset($types[$field]) && 'object' !== $types[$field]) {
                $notObjects[] = $field;
            }
        }

        /** @var array<string, mixed> $payload */
        return Alert::fromVerifiedPayload($payload, $notObjects);
    }

    /**
     * The JSON type (`object`, `array`, `string`, `number`, `boolean` or
     * `null`) of each member of a top-level JSON object, keyed by its decoded
     * name; the last one wins for a repeated name, as in `json_decode()`.
     * Null when the document is not an object. `$json` must be valid JSON.
     *
     * @return array<string, string>|null
     */
    private static function topLevelTypes(string $json): ?array
    {
        $length = \strlen($json);
        $at = strspn($json, " \t\n\r");
        if ($at >= $length || '{' !== $json[$at]) {
            return null;
        }
        $types = [];
        ++$at;
        while (true) {
            $at += strspn($json, " \t\n\r,", $at);
            if ($at >= $length || '}' === $json[$at]) {
                return $types;
            }
            $keyStart = $at;
            $at = self::skipString($json, $at);
            $name = json_decode(substr($json, $keyStart, $at - $keyStart), false, 1, \JSON_THROW_ON_ERROR);
            $at += strspn($json, " \t\n\r:", $at);
            $types[\is_string($name) ? $name : ''] = match ($json[$at]) {
                '{' => 'object',
                '[' => 'array',
                '"' => 'string',
                't', 'f' => 'boolean',
                'n' => 'null',
                default => 'number',
            };
            $at = self::skipValue($json, $at);
        }
    }

    /** The offset just after the JSON string that starts at `$at`. */
    private static function skipString(string $json, int $at): int
    {
        ++$at;
        while (true) {
            $at += strcspn($json, '"\\', $at);
            if ($at >= \strlen($json) || '"' === $json[$at]) {
                return $at + 1;
            }
            $at += 2;
        }
    }

    /** The offset just after the JSON value that starts at `$at`. */
    private static function skipValue(string $json, int $at): int
    {
        if ('"' === $json[$at]) {
            return self::skipString($json, $at);
        }
        if ('{' !== $json[$at] && '[' !== $json[$at]) {
            return $at + strcspn($json, ",} \t\n\r", $at);
        }
        $depth = 0;
        $length = \strlen($json);
        while ($at < $length) {
            $at += strcspn($json, '"{}[]', $at);
            if ($at >= $length) {
                break;
            }
            $char = $json[$at];
            if ('"' === $char) {
                $at = self::skipString($json, $at);
                continue;
            }
            ++$at;
            $depth += '{' === $char || '[' === $char ? 1 : -1;
            if (0 === $depth) {
                break;
            }
        }

        return $at;
    }

    /**
     * Whether `|now - timestamp| <= tolerance`, for a timestamp of any number
     * of digits. One too large for an integer is compared as a decimal with
     * `now + tolerance`, so nothing overflows on 32-bit or 64-bit PHP.
     */
    private static function withinTolerance(string $timestamp, int $now, int $tolerance): bool
    {
        $digits = ltrim($timestamp, '0');
        if (self::compareDecimals($digits, (string) \PHP_INT_MAX) > 0) {
            // Later than now, which is at most PHP_INT_MAX.
            return $now >= 0 && self::compareDecimals($digits, self::addDecimals((string) $now, (string) $tolerance)) <= 0;
        }
        $seconds = (int) $digits;

        // Compared without subtracting across zero, so nothing overflows.
        if ($seconds >= $now) {
            return $now >= 0 ? $seconds - $now <= $tolerance : $seconds - $tolerance <= $now;
        }

        return $now - $tolerance <= $seconds;
    }

    /** Compares two non-negative decimals without leading zeros, like `strcmp()`. */
    private static function compareDecimals(string $a, string $b): int
    {
        return \strlen($a) !== \strlen($b) ? \strlen($a) <=> \strlen($b) : strcmp($a, $b) <=> 0;
    }

    /** The sum of two non-negative decimals without leading zeros, as a decimal. */
    private static function addDecimals(string $a, string $b): string
    {
        $width = max(\strlen($a), \strlen($b)) + 1;
        $sum = str_repeat('0', $width);
        $a = str_pad($a, $width, '0', \STR_PAD_LEFT);
        $b = str_pad($b, $width, '0', \STR_PAD_LEFT);
        $carry = 0;
        for ($i = $width - 1; $i >= 0; --$i) {
            $digit = (int) $a[$i] + (int) $b[$i] + $carry;
            $sum[$i] = (string) ($digit % 10);
            $carry = intdiv($digit, 10);
        }

        return ltrim($sum, '0');
    }
}
