<?php

declare(strict_types=1);

namespace Didit\Webhooks;

/**
 * The alert webhook `webhook_type` values this SDK version knows. Didit may
 * add types at any time; {@see Alert::fromPayload()} returns them as
 * {@see Alerts\UnknownAlert}.
 */
final class AlertType
{
    /** A verification was completed and flagged for manual review. */
    public const VERIFICATION_IN_REVIEW = 'alert.verification.in_review';

    /** A business verification needs manual review. */
    public const BUSINESS_VERIFICATION_IN_REVIEW = 'alert.business_verification.in_review';

    /** Transaction monitoring rules flagged a transaction for review. */
    public const TRANSACTION_HELD = 'alert.transaction.held';

    /** Ongoing AML monitoring found a new hit. */
    public const AML_MONITORING_HIT = 'alert.aml.monitoring_hit';

    /** The organization's balance dropped below its threshold. */
    public const BILLING_LOW_BALANCE = 'alert.billing.low_balance';

    /** Ongoing bank connections are about to end, or ended, because the coming month is not paid. */
    public const BILLING_BANK_CONNECTIONS_ENDING = 'alert.billing.bank_connections_ending';

    /** An automatic top-up failed because the card was declined. */
    public const BILLING_AUTOREFILL_FAILED = 'alert.billing.autorefill_failed';

    /** An automatic charge was declined on one card and paid with a backup card. */
    public const BILLING_BACKUP_CARD_CHARGED = 'alert.billing.backup_card_charged';

    /** Deliveries to one of the verification webhook endpoints are failing. */
    public const WEBHOOK_DELIVERY_FAILING = 'alert.webhook.delivery_failing';

    /** A service the organization uses is degraded or down. */
    public const SERVICE_DEGRADED = 'alert.service.degraded';

    /** A degraded or down service is back to normal. */
    public const SERVICE_RECOVERED = 'alert.service.recovered';

    /** A test sent with the destination's Send test button. */
    public const TEST = 'alert.test';

    /** Every type above, in the contract's order. */
    public const ALL = [
        self::VERIFICATION_IN_REVIEW,
        self::BUSINESS_VERIFICATION_IN_REVIEW,
        self::TRANSACTION_HELD,
        self::AML_MONITORING_HIT,
        self::BILLING_LOW_BALANCE,
        self::BILLING_BANK_CONNECTIONS_ENDING,
        self::BILLING_AUTOREFILL_FAILED,
        self::BILLING_BACKUP_CARD_CHARGED,
        self::WEBHOOK_DELIVERY_FAILING,
        self::SERVICE_DEGRADED,
        self::SERVICE_RECOVERED,
        self::TEST,
    ];

    private function __construct()
    {
    }
}
