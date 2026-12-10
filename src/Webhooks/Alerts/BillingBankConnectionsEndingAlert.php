<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

use Didit\Webhooks\Alert;

/**
 * `alert.billing.bank_connections_ending`: ongoing bank connections end at
 * 20:00 UTC on the month's last day unless the coming month is paid. Sent as
 * the warning, as a reminder the day before, and once they end: `data.label`
 * is `Deadline` until then and `Ended on` afterwards.
 *
 * @extends Alert<AlertData>
 */
final class BillingBankConnectionsEndingAlert extends Alert
{
}
