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

        $signatures = array_values(array_filter(
            $headerValues[WebhookSupport::lowerAscii(self::HEADER_SIGNATURE_V2)] ?? [],
            static fn (string $value): bool => '' !== $value,
        ));
        if ([] === $signatures) {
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

        try {
            $payload = json_decode($rawBody, true, 512, \JSON_THROW_ON_ERROR | \JSON_BIGINT_AS_STRING);
        } catch (\JsonException) {
            $payload = null;
        }
        if (!\is_array($payload) || !str_starts_with(ltrim($rawBody, " \t\n\r"), '{') || !\is_string($payload['webhook_type'] ?? null)) {
            throw new WebhookVerificationException(
                WebhookVerificationException::INVALID_PAYLOAD,
                'The alert body is not a JSON object with a string webhook_type.',
            );
        }

        /** @var array<string, mixed> $payload */
        return Alert::fromPayload($payload);
    }

    /**
     * Whether `|now - timestamp| <= tolerance`, for a timestamp of any number
     * of digits: one too long for an integer is always out of tolerance.
     */
    private static function withinTolerance(string $timestamp, int $now, int $tolerance): bool
    {
        $digits = ltrim($timestamp, '0');
        if (\strlen($digits) > 18) {
            return false;
        }

        return abs($now - (int) $digits) <= $tolerance;
    }
}
