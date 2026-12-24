<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

use Didit\Webhooks\Alert;

/**
 * `alert.webhook.delivery_failing`: deliveries to one of the verification webhook endpoints are failing.
 *
 * @extends Alert<AlertData>
 */
final class WebhookDeliveryFailingAlert extends Alert
{
}
