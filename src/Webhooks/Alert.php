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
 *
 * @template-covariant TData of AlertData the class of `$data` for this alert type
 */
abstract class Alert extends BaseModel
{
    public const SEVERITY_INFO = 'info';

    public const SEVERITY_WARNING = 'warning';

    public const SEVERITY_CRITICAL = 'critical';

    /**
     * @internal the fields typed as objects, whose JSON type
     * {@see AlertWebhook::verify()} checks before they are decoded
     */
    public const OBJECT_FIELDS = ['organization', 'data'];

    /**
     * Fields whose JSON value is not an object, set only while
     * {@see self::fromVerifiedPayload()} builds an alert.
     *
     * @var list<string>
     */
    private static array $notObjects = [];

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

    /** The organization the alert belongs to; null when it is missing or not an object. */
    public readonly ?AlertOrganization $organization;

    /** Short English headline. */
    public readonly ?string $title;

    /** English explanation; can be empty. */
    public readonly ?string $subtitle;

    /**
     * What the alert is about: `event`, `label` and `value`, plus the keys
     * some alert types add, typed per alert type:
     * {@see Alerts\BillingAutorefillFailedAlertData} on
     * `alert.billing.autorefill_failed` and {@see Alerts\ServiceStatusAlertData}
     * on the two service alerts. Null when it is missing or not an object.
     *
     * @var TData|null
     */
    public readonly ?AlertData $data;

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
        $organization = \in_array('organization', self::$notObjects, true) ? null : Hydrate::assoc($payload['organization'] ?? null);
        $this->organization = null === $organization ? null : new AlertOrganization($organization);
        $this->title = Hydrate::string($payload['title'] ?? null);
        $this->subtitle = Hydrate::string($payload['subtitle'] ?? null);
        $data = \in_array('data', self::$notObjects, true) ? null : Hydrate::assoc($payload['data'] ?? null);
        $this->data = null === $data ? null : $this->dataFrom($data);
        $this->url = Hydrate::string($payload['url'] ?? null);
    }

    /**
     * Builds the alert class that matches the payload's `webhook_type`,
     * without verifying anything. Use {@see AlertWebhook::verify()} on
     * deliveries. An empty PHP array is read as an empty object here; only
     * `verify()`, which sees the JSON, can tell it from an empty list.
     *
     * @param array<string, mixed> $payload the decoded JSON body
     *
     * @return self<AlertData>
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
     * @internal builds the alert from a verified body, where `$notObjects`
     * names the {@see self::OBJECT_FIELDS} whose JSON value is not an object
     * (an empty JSON list decodes to the same PHP array as an empty object)
     *
     * @param array<string, mixed> $payload the decoded JSON body
     * @param list<string> $notObjects
     *
     * @return self<AlertData>
     */
    public static function fromVerifiedPayload(array $payload, array $notObjects): self
    {
        self::$notObjects = $notObjects;
        try {
            return self::fromPayload($payload);
        } finally {
            self::$notObjects = [];
        }
    }

    /**
     * The typed `data` of this alert type.
     *
     * @param array<string, mixed> $data
     *
     * @return TData
     */
    protected function dataFrom(array $data): AlertData
    {
        $typed = new AlertData($data);
        /** @var TData $typed */

        return $typed;
    }
}
