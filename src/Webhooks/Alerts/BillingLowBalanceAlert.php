<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

use Didit\Webhooks\Alert;

/**
 * `alert.billing.low_balance`: the balance dropped below the threshold set for it.
 *
 * @extends Alert<AlertData>
 */
final class BillingLowBalanceAlert extends Alert
{
}
