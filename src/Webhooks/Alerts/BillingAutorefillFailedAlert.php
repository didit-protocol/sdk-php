<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

use Didit\Core\Hydrate;
use Didit\Webhooks\Alert;

/**
 * `alert.billing.autorefill_failed`: an automatic top-up of the balance
 * failed because the card was declined.
 */
final class BillingAutorefillFailedAlert extends Alert
{
    /** `data.paused`: whether automatic top-ups are paused until the card is updated. */
    public readonly ?bool $paused;

    /**
     * @param array<string, mixed> $payload the decoded JSON body
     */
    public function __construct(array $payload)
    {
        parent::__construct($payload);
        $this->paused = Hydrate::bool($this->data->get('paused'));
    }
}
