<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

use Didit\Core\Hydrate;

/**
 * The `data` of `alert.billing.autorefill_failed`: {@see AlertData} plus `paused`.
 */
final class BillingAutorefillFailedAlertData extends AlertData
{
    /** Whether automatic top-ups are paused until the card is updated. */
    public readonly ?bool $paused;

    /**
     * @param array<string, mixed> $data the decoded JSON object
     */
    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->paused = Hydrate::bool($data['paused'] ?? null);
    }
}
