<?php

declare(strict_types=1);

/*
 * A Didit alert webhook receiver in plain PHP, with no framework.
 *
 *     DIDIT_ALERT_SECRET=whsec_test_... php -S 127.0.0.1:8081 examples/webhooks/alerts_plain_php.php
 *
 * Then add an Alert webhook destination with its URL in Organization settings >
 * Team notifications (in development through a tunnel), and click Send test.
 * Alerts are not verification webhooks: they have their own secret and
 * signature, so this receiver uses AlertWebhook::verify(), not Webhook::verify().
 *
 * Safe by default: without DIDIT_ALERT_SECRET it answers every request with
 * 503 and serves nothing; it accepts only POST (405 with `Allow: POST`
 * otherwise) and refuses bodies over 256 KiB (413) before verifying. It keeps
 * no state between requests.
 */

require __DIR__ . '/../../vendor/autoload.php';

use Didit\Exception\ConfigurationException;
use Didit\Exception\WebhookVerificationException;
use Didit\Webhooks\Alert;
use Didit\Webhooks\Alerts;
use Didit\Webhooks\AlertWebhook;

/** Largest accepted body. Didit's alerts are a few kilobytes. */
const MAX_ALERT_BODY_BYTES = 262144;

/**
 * @param array<string, mixed> $body
 * @param array<string, string> $headers
 */
function respondToAlert(int $status, array $body, array $headers = []): never
{
    http_response_code($status);
    foreach ($headers as $name => $value) {
        header("{$name}: {$value}");
    }
    header('Content-Type: application/json');
    echo json_encode($body, \JSON_UNESCAPED_SLASHES | \JSON_THROW_ON_ERROR);
    exit();
}

/**
 * The request headers from getallheaders() (php -S, PHP-FPM, Apache), names
 * in any case.
 *
 * @return array<string, string>
 */
function alertRequestHeaders(): array
{
    $all = getallheaders();
    $headers = [];
    foreach (is_array($all) ? $all : [] as $name => $value) {
        if (is_string($name) && is_string($value)) {
            $headers[$name] = $value;
        }
    }

    return $headers;
}

/**
 * The raw request body, or null when it is larger than MAX_ALERT_BODY_BYTES.
 * Reads at most one byte more than the limit, whatever Content-Length says.
 */
function readAlertBody(): ?string
{
    $length = $_SERVER['CONTENT_LENGTH'] ?? null;
    if (is_numeric($length) && (int) $length > MAX_ALERT_BODY_BYTES) {
        return null;
    }
    $input = fopen('php://input', 'r');
    if (false === $input) {
        return '';
    }
    $body = stream_get_contents($input, MAX_ALERT_BODY_BYTES + 1);
    fclose($input);
    if (false === $body) {
        return '';
    }

    return strlen($body) > MAX_ALERT_BODY_BYTES ? null : $body;
}

/**
 * Your alert handling. Didit retries an alert for about 24 hours until it gets
 * a 2xx, with the same `$alert->alertId`: use it to ignore duplicates, and
 * answer within five seconds (queue slow work).
 *
 * @param Alert<Alerts\AlertData> $alert
 */
function handleAlert(Alert $alert): string
{
    if ($alert instanceof Alerts\ServiceStatusAlert) {
        // alert.service.degraded and alert.service.recovered: $alert->data is the incident.
        $incident = $alert->data;

        return "{$incident?->serviceName} is {$incident?->status} (incident {$incident?->incidentId})";
    }
    if ($alert instanceof Alerts\BillingAutorefillFailedAlert) {
        return 'auto-refill failed' . (true === $alert->data?->paused ? ' and is paused until the card is updated' : '');
    }
    if ($alert instanceof Alerts\UnknownAlert) {
        // A type this SDK version does not know: every field is in $alert->toArray().
        return "{$alert->webhookType} received";
    }

    // Every alert has a headline, what it is about and a console link.
    return "[{$alert->severity}] {$alert->title}: {$alert->data?->label} {$alert->data?->value} {$alert->url}";
}

// No route at all until the secret is configured.
$secret = getenv('DIDIT_ALERT_SECRET');
if (false === $secret || '' === $secret) {
    respondToAlert(503, ['error' => 'not_configured']);
}
if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? null)) {
    respondToAlert(405, ['error' => 'method_not_allowed'], ['Allow' => 'POST']);
}
$body = readAlertBody();
if (null === $body) {
    respondToAlert(413, ['error' => 'body_too_large']);
}

try {
    // The raw body, exactly as received, and the full secret including "whsec_".
    $alert = AlertWebhook::verify($body, alertRequestHeaders(), $secret);
} catch (WebhookVerificationException $e) {
    // 400, not 401: Didit marks a destination that answers 401, 403, 404 or 410 for reconnection.
    error_log("Rejected Didit alert: {$e->reason}");
    respondToAlert(400, ['error' => $e->reason]);
} catch (ConfigurationException $e) {
    error_log("Didit alert receiver misconfigured: {$e->getMessage()}");
    respondToAlert(500, ['error' => 'misconfigured']);
}

error_log('Didit alert ' . $alert::class . ': ' . handleAlert($alert));

respondToAlert(200, ['received' => true, 'alert_id' => $alert->alertId, 'webhook_type' => $alert->webhookType]);
