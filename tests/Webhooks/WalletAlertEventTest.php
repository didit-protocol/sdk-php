<?php

declare(strict_types=1);

namespace Didit\Tests\Webhooks;

use Didit\Exception\WebhookVerificationException;
use Didit\Webhooks\CanonicalJson;
use Didit\Webhooks\Event;
use Didit\Webhooks\Events\UnknownEvent;
use Didit\Webhooks\Events\WalletAlertTriggeredEvent;
use Didit\Webhooks\EventType;
use Didit\Webhooks\Webhook;
use PHPUnit\Framework\TestCase;

/**
 * `wallet.alert.triggered` through the public `Webhook::verify` path, from
 * signed synthetic bodies.
 *
 * @internal
 */
final class WalletAlertEventTest extends TestCase
{
    private const SECRET = 'whsec_test_wallet_alert_0001';

    private const NOW = 1760702400;

    private const BODY = [
        'alert_id' => 'aaaaaaaa-0000-4000-8000-000000000001',
        'alert_event' => 'opened',
        'alert_status' => 'OPEN',
        'alert_code' => 'SANCTIONS_EXPOSURE',
        'alert_title' => 'Sanctions exposure',
        'risk_score' => 92,
        'severity' => 'CRITICAL',
        'sanctions_hit' => true,
        'triggered_at' => '2026-12-03T09:00:00.123456+00:00',
        'screened_address_id' => 'bbbbbbbb-0000-4000-8000-000000000001',
        'wallet_address' => '0x1111111111111111111111111111111111111111',
        'blockchain' => 'BASE',
        'dominant_risk_category' => 'sanctions',
        'ongoing_monitoring' => true,
        'screening_source' => 'TRANSACTION',
        'transaction_id' => 'cccccccc-0000-4000-8000-000000000001',
        'event_id' => 'dddddddd-0000-4000-8000-000000000001',
        'application_id' => 'eeeeeeee-0000-4000-8000-000000000001',
        'environment' => 'live',
        'timestamp' => self::NOW,
        'created_at' => self::NOW,
        'webhook_type' => 'wallet.alert.triggered',
    ];

    public function testReadsEveryFieldOfASignedDelivery(): void
    {
        $event = $this->receive(self::BODY);

        self::assertInstanceOf(WalletAlertTriggeredEvent::class, $event);
        self::assertSame('X-Signature', $event->verifiedWith());
        self::assertTrue($event->bodyAuthenticated());
        self::assertSame(EventType::WALLET_ALERT_TRIGGERED, $event->webhookType);
        self::assertSame('dddddddd-0000-4000-8000-000000000001', $event->eventId);
        self::assertSame('aaaaaaaa-0000-4000-8000-000000000001', $event->alertId);
        self::assertSame('opened', $event->alertEvent);
        self::assertSame('OPEN', $event->alertStatus);
        self::assertSame('SANCTIONS_EXPOSURE', $event->alertCode);
        self::assertSame('Sanctions exposure', $event->alertTitle);
        self::assertSame(92, $event->riskScore);
        self::assertSame('CRITICAL', $event->severity);
        self::assertTrue($event->sanctionsHit);
        self::assertSame('2026-12-03T09:00:00.123456+00:00', $event->triggeredAt?->format('Y-m-d\TH:i:s.uP'));
        self::assertSame('bbbbbbbb-0000-4000-8000-000000000001', $event->screenedAddressId);
        self::assertSame('0x1111111111111111111111111111111111111111', $event->walletAddress);
        self::assertSame('BASE', $event->blockchain);
        self::assertSame('sanctions', $event->dominantRiskCategory);
        self::assertTrue($event->ongoingMonitoring);
        self::assertSame('TRANSACTION', $event->screeningSource);
        self::assertSame('cccccccc-0000-4000-8000-000000000001', $event->transactionId);
        self::assertSame(self::BODY, $event->toArray());
    }

    public function testVerifiesWithOnlyTheCanonicalSignature(): void
    {
        $body = json_encode(self::BODY, \JSON_THROW_ON_ERROR);
        $signature = hash_hmac('sha256', CanonicalJson::encode(json_decode($body, false, 512, \JSON_THROW_ON_ERROR)), self::SECRET);
        $event = Webhook::verify($body, ['X-Signature-V2' => $signature], self::SECRET, now: self::NOW);

        self::assertInstanceOf(WalletAlertTriggeredEvent::class, $event);
        self::assertSame('X-Signature-V2', $event->verifiedWith());
        self::assertSame(92, $event->riskScore);
    }

    public function testKeepsNullFieldsAndValuesThisVersionDoesNotKnow(): void
    {
        $body = array_replace(self::BODY, [
            'alert_event' => 'some_future_event',
            'alert_status' => 'SOME_FUTURE_STATUS',
            'alert_code' => 'SOME_FUTURE_CODE',
            'severity' => 'SOME_FUTURE_SEVERITY',
            'screening_source' => 'SOME_FUTURE_SOURCE',
            'triggered_at' => null,
            'dominant_risk_category' => null,
            'transaction_id' => null,
            'some_future_field' => ['a' => 1],
        ]);
        $event = $this->receive($body);

        self::assertInstanceOf(WalletAlertTriggeredEvent::class, $event);
        self::assertSame('some_future_event', $event->alertEvent);
        self::assertSame('SOME_FUTURE_STATUS', $event->alertStatus);
        self::assertSame('SOME_FUTURE_CODE', $event->alertCode);
        self::assertSame('SOME_FUTURE_SEVERITY', $event->severity);
        self::assertSame('SOME_FUTURE_SOURCE', $event->screeningSource);
        self::assertNull($event->triggeredAt);
        self::assertNull($event->dominantRiskCategory);
        self::assertNull($event->transactionId);
        self::assertSame($body, $event->toArray());
    }

    public function testMalformedFieldsReadNullAndStayReadableAsSent(): void
    {
        $body = array_replace(self::BODY, [
            'alert_id' => ['x'],
            'risk_score' => 'high',
            'sanctions_hit' => 'yes',
            'triggered_at' => 'yesterday',
        ]);
        unset($body['blockchain']);
        $event = $this->receive($body);

        self::assertInstanceOf(WalletAlertTriggeredEvent::class, $event);
        self::assertNull($event->alertId);
        self::assertNull($event->riskScore);
        self::assertNull($event->sanctionsHit);
        self::assertNull($event->triggeredAt);
        self::assertNull($event->blockchain);
        self::assertSame('0x1111111111111111111111111111111111111111', $event->walletAddress);
        self::assertSame($body, $event->toArray());
    }

    public function testASimilarUnknownTypeStaysUnknown(): void
    {
        $body = array_replace(self::BODY, ['webhook_type' => 'wallet.alert.cleared']);
        $event = $this->receive($body);

        self::assertInstanceOf(UnknownEvent::class, $event);
        self::assertSame($body, $event->toArray());
    }

    public function testRejectsATamperedBody(): void
    {
        $body = json_encode(self::BODY, \JSON_THROW_ON_ERROR);
        $tampered = str_replace('"risk_score":92', '"risk_score":1', $body);
        self::assertNotSame($body, $tampered);

        try {
            Webhook::verify($tampered, $this->headers($body), self::SECRET, now: self::NOW);
            self::fail('a tampered body must not verify');
        } catch (WebhookVerificationException $e) {
            self::assertSame(WebhookVerificationException::INVALID_SIGNATURE, $e->reason);
        }
    }

    public function testRejectsASignedBodyThatIsNotAJsonObject(): void
    {
        $body = '{"webhook_type":"wallet.alert.triggered"';

        try {
            Webhook::verify($body, $this->headers($body), self::SECRET, now: self::NOW);
            self::fail('a body that is not JSON must not parse');
        } catch (WebhookVerificationException $e) {
            self::assertSame(WebhookVerificationException::INVALID_PAYLOAD, $e->reason);
        }
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function receive(array $payload): Event
    {
        $body = json_encode($payload, \JSON_THROW_ON_ERROR);

        return Webhook::verify($body, $this->headers($body), self::SECRET, now: self::NOW);
    }

    /**
     * @return array<string, string>
     */
    private function headers(string $body): array
    {
        return ['X-Signature' => hash_hmac('sha256', $body, self::SECRET), 'X-Timestamp' => (string) self::NOW];
    }
}
