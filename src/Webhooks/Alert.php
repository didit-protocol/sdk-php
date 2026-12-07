<?php

declare(strict_types=1);

namespace Didit\Webhooks;

use Didit\Core\BaseModel;
use Didit\Core\Hydrate;
use Didit\Webhooks\Alerts\AlertData;
use Didit\Webhooks\Alerts\AlertOrganization;
use Didit\Webhooks\Alerts\AmlMonitoringHitAlert;
use Didit\Webhooks\Alerts\BillingAutorefillFailedAlert;
use Didit\Webhooks\Alerts\BillingBackupCardChargedAlert;
use Didit\Webhooks\Alerts\BillingBankConnectionsEndingAlert;
use Didit\Webhooks\Alerts\BillingLowBalanceAlert;
use Didit\Webhooks\Alerts\BusinessVerificationInReviewAlert;
use Didit\Webhooks\Alerts\ServiceDegradedAlert;
use Didit\Webhooks\Alerts\ServiceRecoveredAlert;
use Didit\Webhooks\Alerts\TestAlert;
use Didit\Webhooks\Alerts\TransactionHeldAlert;
use Didit\Webhooks\Alerts\UnknownAlert;
use Didit\Webhooks\Alerts\VerificationInReviewAlert;
use Didit\Webhooks\Alerts\WebhookDeliveryFailingAlert;

/**
 * A team alert sent to an Alert webhook destination (DESIGN.md section 9.5).
 * {@see AlertWebhook::verify()} returns the subclass that matches
 * `webhook_type` ({@see AlertType}), or {@see UnknownAlert} for a type this
 * SDK version does not know.
 *
 * Every field Didit sent stays readable through {@see self::toArray()} and
 * array access, including fields and `data` keys this SDK version does not
 * type yet.
 */
abstract class Alert extends BaseModel
{
    public const SEVERITY_INFO = 'info';

    public const SEVERITY_WARNING = 'warning';

    public const SEVERITY_CRITICAL = 'critical';

    /**
     * Unique id of the alert, `alt_` and 16 hex characters. Every retry
     * carries the same id: use it to ignore duplicates.
     */
    public readonly ?string $alertId;

    /** The alert type ({@see AlertType}). */
    public readonly ?string $webhookType;

    /** Unix seconds when Didit created the alert; the same on every retry. */
    public readonly ?int $createdAt;

    /** `info`, `warning` or `critical` ({@see self::SEVERITY_INFO} and the others). */
    public readonly ?string $severity;

    /** The organization the alert belongs to. */
    public readonly AlertOrganization $organization;

    /** Short English headline. */
    public readonly ?string $title;

    /** English explanation; can be empty. */
    public readonly ?string $subtitle;

    /**
     * What the alert is about: `event`, `label` and `value`, plus the keys
     * some alert types add. Service alerts hold {@see Alerts\ServiceStatusAlertData}.
     */
    public readonly AlertData $data;

    /** Link to the related page in the Didit console. */
    public readonly ?string $url;

    /**
     * @param array<string, mixed> $payload the decoded JSON body
     */
    public function __construct(array $payload)
    {
        parent::__construct($payload);
        $this->alertId = Hydrate::string($payload['alert_id'] ?? null);
        $this->webhookType = Hydrate::string($payload['webhook_type'] ?? null);
        $this->createdAt = Hydrate::int($payload['created_at'] ?? null);
        $this->severity = Hydrate::string($payload['severity'] ?? null);
        $this->organization = new AlertOrganization(Hydrate::assoc($payload['organization'] ?? null) ?? []);
        $this->title = Hydrate::string($payload['title'] ?? null);
        $this->subtitle = Hydrate::string($payload['subtitle'] ?? null);
        $this->data = static::dataFrom(Hydrate::assoc($payload['data'] ?? null) ?? []);
        $this->url = Hydrate::string($payload['url'] ?? null);
    }

    /**
     * Builds the alert class that matches the payload's `webhook_type`,
     * without verifying anything. Use {@see AlertWebhook::verify()} on
     * deliveries.
     *
     * @param array<string, mixed> $payload the decoded JSON body
     */
    public static function fromPayload(array $payload): self
    {
        return match (Hydrate::string($payload['webhook_type'] ?? null)) {
            AlertType::VERIFICATION_IN_REVIEW => new VerificationInReviewAlert($payload),
            AlertType::BUSINESS_VERIFICATION_IN_REVIEW => new BusinessVerificationInReviewAlert($payload),
            AlertType::TRANSACTION_HELD => new TransactionHeldAlert($payload),
            AlertType::AML_MONITORING_HIT => new AmlMonitoringHitAlert($payload),
            AlertType::BILLING_LOW_BALANCE => new BillingLowBalanceAlert($payload),
            AlertType::BILLING_BANK_CONNECTIONS_ENDING => new BillingBankConnectionsEndingAlert($payload),
            AlertType::BILLING_AUTOREFILL_FAILED => new BillingAutorefillFailedAlert($payload),
            AlertType::BILLING_BACKUP_CARD_CHARGED => new BillingBackupCardChargedAlert($payload),
            AlertType::WEBHOOK_DELIVERY_FAILING => new WebhookDeliveryFailingAlert($payload),
            AlertType::SERVICE_DEGRADED => new ServiceDegradedAlert($payload),
            AlertType::SERVICE_RECOVERED => new ServiceRecoveredAlert($payload),
            AlertType::TEST => new TestAlert($payload),
            default => new UnknownAlert($payload),
        };
    }

    /**
     * The typed `data` of this alert type.
     *
     * @param array<string, mixed> $data
     */
    protected static function dataFrom(array $data): AlertData
    {
        return new AlertData($data);
    }
}
