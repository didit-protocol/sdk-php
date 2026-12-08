<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

use Didit\Webhooks\Alert;

/**
 * `alert.billing.backup_card_charged`: an automatic charge was declined on one card and paid with a backup card.
 *
 * @extends Alert<AlertData>
 */
final class BillingBackupCardChargedAlert extends Alert
{
}
