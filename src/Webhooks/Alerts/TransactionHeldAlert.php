<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

use Didit\Webhooks\Alert;

/**
 * `alert.transaction.held`: transaction monitoring rules flagged a transaction for review.
 *
 * @extends Alert<AlertData>
 */
final class TransactionHeldAlert extends Alert
{
}
