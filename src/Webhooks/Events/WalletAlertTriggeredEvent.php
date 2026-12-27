<?php

declare(strict_types=1);

namespace Didit\Webhooks\Events;

use Didit\Core\Hydrate;
use Didit\Webhooks\Event;

/**
 * `wallet.alert.triggered`: a screened wallet's alert opened, reopened or got
 * worse.
 */
final class WalletAlertTriggeredEvent extends Event
{
    /** The alert id. */
    public readonly ?string $alertId;

    /** What happened to the alert: `opened`, `reopened` or `worsened`. */
    public readonly ?string $alertEvent;

    /** The alert's review status: `OPEN`, `UNDER_REVIEW`, `ESCALATED` or `CLEARED`. */
    public readonly ?string $alertStatus;

    /** What raised the alert: `HIGH_WALLET_RISK_SCORE` or `SANCTIONS_EXPOSURE`. */
    public readonly ?string $alertCode;

    /** The alert code's English label. */
    public readonly ?string $alertTitle;

    /** The wallet's risk score, 0 to 100. */
    public readonly ?int $riskScore;

    /** `UNKNOWN`, `LOW`, `MEDIUM`, `HIGH` or `CRITICAL`. */
    public readonly ?string $severity;

    /** Whether the screening found sanctions exposure. */
    public readonly ?bool $sanctionsHit;

    /** When the screening that triggered the alert ran; null when not known. */
    public readonly ?\DateTimeImmutable $triggeredAt;

    /** The screened address id. */
    public readonly ?string $screenedAddressId;

    /** The wallet address, as it was screened. */
    public readonly ?string $walletAddress;

    /** The blockchain of the wallet, for example `BASE`. */
    public readonly ?string $blockchain;

    /** The wallet's main risk category; null when the screening named none. */
    public readonly ?string $dominantRiskCategory;

    /** Whether ongoing monitoring is on for the address. */
    public readonly ?bool $ongoingMonitoring;

    /** Where the last screening of the address came from: `API`, `MANUAL`, `TRANSACTION` or `MONITORING`. */
    public readonly ?string $screeningSource;

    /** The transaction the wallet was screened for; null outside transactions. */
    public readonly ?string $transactionId;

    /**
     * @param array<string, mixed> $data the decoded JSON body
     */
    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->alertId = Hydrate::string($data['alert_id'] ?? null);
        $this->alertEvent = Hydrate::string($data['alert_event'] ?? null);
        $this->alertStatus = Hydrate::string($data['alert_status'] ?? null);
        $this->alertCode = Hydrate::string($data['alert_code'] ?? null);
        $this->alertTitle = Hydrate::string($data['alert_title'] ?? null);
        $this->riskScore = Hydrate::int($data['risk_score'] ?? null);
        $this->severity = Hydrate::string($data['severity'] ?? null);
        $this->sanctionsHit = Hydrate::bool($data['sanctions_hit'] ?? null);
        $this->triggeredAt = Hydrate::dateTime($data['triggered_at'] ?? null);
        $this->screenedAddressId = Hydrate::string($data['screened_address_id'] ?? null);
        $this->walletAddress = Hydrate::string($data['wallet_address'] ?? null);
        $this->blockchain = Hydrate::string($data['blockchain'] ?? null);
        $this->dominantRiskCategory = Hydrate::string($data['dominant_risk_category'] ?? null);
        $this->ongoingMonitoring = Hydrate::bool($data['ongoing_monitoring'] ?? null);
        $this->screeningSource = Hydrate::string($data['screening_source'] ?? null);
        $this->transactionId = Hydrate::string($data['transaction_id'] ?? null);
    }
}
