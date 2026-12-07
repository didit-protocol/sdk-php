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
 */

require __DIR__ . '/../../vendor/autoload.php';

use Didit\Exception\ConfigurationException;
use Didit\Exception\WebhookVerificationException;
use Didit\Webhooks\Alert;
use Didit\Webhooks\Alerts;
use Didit\Webhooks\AlertWebhook;

/**
 * @param array<string, mixed> $body
 */
function respondToAlert(int $status, array $body): never
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($body, \JSON_UNESCAPED_SLASHES | \JSON_THROW_ON_ERROR);
    exit;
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
 * Your alert handling. Didit retries an alert for about 24 hours until it gets
 * a 2xx, with the same `$alert->alertId`: use it to ignore duplicates, and
 * answer within five seconds (queue slow work).
 */
function handleAlert(Alert $alert): string
{
    if ($alert instanceof Alerts\ServiceStatusAlert) {
        // alert.service.degraded and alert.service.recovered.
        $status = $alert->serviceStatus;

        return "{$status->serviceName} is {$status->status} (incident {$status->incidentId})";
    }
    if ($alert instanceof Alerts\BillingAutorefillFailedAlert) {
        return 'auto-refill failed' . (true === $alert->paused ? ' and is paused until the card is updated' : '');
    }
    if ($alert instanceof Alerts\UnknownAlert) {
        // A type this SDK version does not know: every field is in $alert->toArray().
        return "{$alert->webhookType} received";
    }

    // Every alert has a headline, what it is about and a console link.
    return "[{$alert->severity}] {$alert->title}: {$alert->data->label} {$alert->data->value} {$alert->url}";
}

if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? null)) {
    respondToAlert(405, ['error' => 'method_not_allowed']);
}

$secret = getenv('DIDIT_ALERT_SECRET');
if (false === $secret || '' === $secret) {
    respondToAlert(500, ['error' => 'DIDIT_ALERT_SECRET is not set']);
}
$body = file_get_contents('php://input');
if (false === $body) {
    respondToAlert(400, ['error' => 'unreadable_body']);
}

try {
    // The raw body, exactly as received, and the full secret including "whsec_".
    $alert = AlertWebhook::verify($body, alertRequestHeaders(), $secret);
} catch (WebhookVerificationException $e) {
    // 400, not 401: Didit marks a destination that answers 401, 403, 404 or 410 for reconnection.
    error_log("Rejected Didit alert: {$e->reason}");
    respondToAlert(400, ['error' => $e->reason]);
} catch (ConfigurationException $e) {
    respondToAlert(500, ['error' => $e->getMessage()]);
}

error_log('Didit alert ' . $alert::class . ': ' . handleAlert($alert));

respondToAlert(200, ['received' => true, 'alert_id' => $alert->alertId, 'webhook_type' => $alert->webhookType]);
