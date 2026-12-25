<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

use Didit\Webhooks\Alert;

/**
 * `alert.billing.autorefill_failed`: an automatic top-up of the balance
 * failed because the card was declined. `$data->paused` says whether
 * automatic top-ups are paused until the card is updated.
 *
 * @extends Alert<BillingAutorefillFailedAlertData>
 */
final class BillingAutorefillFailedAlert extends Alert
{
    protected function dataFrom(array $data): BillingAutorefillFailedAlertData
    {
        return new BillingAutorefillFailedAlertData($data);
    }
}
