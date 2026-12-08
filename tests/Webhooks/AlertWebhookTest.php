<?php

declare(strict_types=1);

namespace Didit\Tests\Webhooks;

use Didit\DiditClient;
use Didit\Exception\ConfigurationException;
use Didit\Exception\WebhookVerificationException;
use Didit\Tests\Support\MockHttpClient;
use Didit\Webhooks\Alert;
use Didit\Webhooks\Alerts\AlertData;
use Didit\Webhooks\Alerts\AmlMonitoringHitAlert;
use Didit\Webhooks\Alerts\BillingAutorefillFailedAlert;
use Didit\Webhooks\Alerts\BillingAutorefillFailedAlertData;
use Didit\Webhooks\Alerts\BillingBackupCardChargedAlert;
use Didit\Webhooks\Alerts\BillingBankConnectionsEndingAlert;
use Didit\Webhooks\Alerts\BillingLowBalanceAlert;
use Didit\Webhooks\Alerts\BusinessVerificationInReviewAlert;
use Didit\Webhooks\Alerts\ServiceDegradedAlert;
use Didit\Webhooks\Alerts\ServiceRecoveredAlert;
use Didit\Webhooks\Alerts\ServiceStatusAlertData;
use Didit\Webhooks\Alerts\TestAlert;
use Didit\Webhooks\Alerts\TransactionHeldAlert;
use Didit\Webhooks\Alerts\UnknownAlert;
use Didit\Webhooks\Alerts\VerificationInReviewAlert;
use Didit\Webhooks\Alerts\WebhookDeliveryFailingAlert;
use Didit\Webhooks\AlertType;
use Didit\Webhooks\AlertWebhook;
use Didit\Webhooks\Webhook;
use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\ServerRequest;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Alert webhooks (DESIGN.md section 9.5). The examples are the ones published
 * for each alert type in openapi-25.json (`x-webhooks`), sent as Didit sends
 * them: compact JSON with sorted keys.
 */
final class AlertWebhookTest extends TestCase
{
    private const SECRET = 'whsec_test_alert_0123456789abcdef';

    private const TIMESTAMP = 1795594502;

    private const NOW = 1795594510;

    /** The `alert.test` example as Didit sends it. */
    private const TEST_BODY = '{"alert_id":"alt_000000000000000c","created_at":1795594511,"data":{"event":"test","label":"Destination","value":"Team alerts"},"organization":{"id":"00000000-0000-4000-8000-000000000001","name":""},"severity":"info","subtitle":"An admin sent this from Team notifications to check that alerts arrive here.","title":"Test alert from Didit","url":"https://business.didit.me/console/00000000-0000-4000-8000-000000000001/settings/notifications","webhook_type":"alert.test"}';

    /**
     * hex(HMAC-SHA256(SECRET, "1795594502." + TEST_BODY)), computed outside
     * this SDK with `openssl dgst -sha256 -hmac`.
     */
    private const TEST_SIGNATURE = 'f16ca3dd26bf39661137c432e9450047d6bce57130f5b38f55d1b9ad23c099ef';

    /** The same HMAC keyed with the secret without its `whsec_` prefix: never accepted. */
    private const UNPREFIXED_SIGNATURE = '3f7cc5daecf1eda055798e1a83021c0805660317e076427a08383d93d557689c';

    private const CLASSES = [
        AlertType::VERIFICATION_IN_REVIEW => VerificationInReviewAlert::class,
        AlertType::BUSINESS_VERIFICATION_IN_REVIEW => BusinessVerificationInReviewAlert::class,
        AlertType::TRANSACTION_HELD => TransactionHeldAlert::class,
        AlertType::AML_MONITORING_HIT => AmlMonitoringHitAlert::class,
        AlertType::BILLING_LOW_BALANCE => BillingLowBalanceAlert::class,
        AlertType::BILLING_BANK_CONNECTIONS_ENDING => BillingBankConnectionsEndingAlert::class,
        AlertType::BILLING_AUTOREFILL_FAILED => BillingAutorefillFailedAlert::class,
        AlertType::BILLING_BACKUP_CARD_CHARGED => BillingBackupCardChargedAlert::class,
        AlertType::WEBHOOK_DELIVERY_FAILING => WebhookDeliveryFailingAlert::class,
        AlertType::SERVICE_DEGRADED => ServiceDegradedAlert::class,
        AlertType::SERVICE_RECOVERED => ServiceRecoveredAlert::class,
        AlertType::TEST => TestAlert::class,
    ];

    public function testAKnownAnswerSignatureVerifies(): void
    {
        $alert = AlertWebhook::verify(self::TEST_BODY, ['X-Timestamp' => (string) self::TIMESTAMP, 'X-Signature-V2' => self::TEST_SIGNATURE], self::SECRET, now: self::NOW);

        self::assertInstanceOf(TestAlert::class, $alert);
        self::assertSame(self::TEST_SIGNATURE, self::sign(self::TEST_BODY), 'the test helper signs like Didit');
    }

    /**
     * The known-answer vector all seven Didit server SDKs test (DESIGN.md
     * section 9.5), computed with openssl.
     */
    public function testTheSharedKnownAnswerVectorVerifies(): void
    {
        $body = '{"alert_id":"alt_000000000000000c","webhook_type":"alert.test"}';
        $headers = ['X-Timestamp' => '1795594511', 'X-Signature-V2' => 'eabd9c5f20bfde457bbdc509e0785a42e3719c6940d78b2d77fb9e248344a338'];

        $alert = AlertWebhook::verify($body, $headers, 'whsec_test_alert_0123456789abcdef', now: 1795594511);

        self::assertInstanceOf(TestAlert::class, $alert);
        self::assertSame('alt_000000000000000c', $alert->alertId);
        self::assertNull($alert->organization);
        self::assertNull($alert->data);
    }

    public function testTheSecretIsUsedWithItsWhsecPrefix(): void
    {
        $headers = ['X-Timestamp' => (string) self::TIMESTAMP, 'X-Signature-V2' => self::UNPREFIXED_SIGNATURE];

        self::assertRejected(WebhookVerificationException::INVALID_SIGNATURE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, now: self::NOW));
        self::assertRejected(WebhookVerificationException::INVALID_SIGNATURE, static fn () => AlertWebhook::verify(self::TEST_BODY, ['X-Timestamp' => (string) self::TIMESTAMP, 'X-Signature-V2' => self::TEST_SIGNATURE], 'test_alert_0123456789abcdef', now: self::NOW));
    }

    /**
     * @return iterable<string, array{string, class-string<Alert<AlertData>>}>
     */
    public static function publishedExamples(): iterable
    {
        foreach (self::examples() as $type => $example) {
            yield $type => [self::compact($example), self::CLASSES[$type] ?? UnknownAlert::class];
        }
    }

    /**
     * @param class-string<Alert<AlertData>> $class
     */
    #[DataProvider('publishedExamples')]
    public function testEveryPublishedExampleVerifiesAsItsTypedAlert(string $body, string $class): void
    {
        $alert = AlertWebhook::verify($body, self::headers($body), self::SECRET, now: self::NOW);

        self::assertInstanceOf($class, $alert);
        /** @var array<string, mixed> $payload */
        $payload = json_decode($body, true, 512, \JSON_THROW_ON_ERROR);
        self::assertSame($payload, $alert->toArray());
        self::assertSame($payload['webhook_type'], $alert->webhookType);
        self::assertMatchesRegularExpression('/^alt_[0-9a-f]{16}$/', (string) $alert->alertId);
        self::assertIsInt($alert->createdAt);
        self::assertContains($alert->severity, [Alert::SEVERITY_INFO, Alert::SEVERITY_WARNING, Alert::SEVERITY_CRITICAL]);
        self::assertSame('00000000-0000-4000-8000-000000000001', $alert->organization?->id);
        self::assertSame('', $alert->organization->name);
        self::assertNotSame('', (string) $alert->title);
        self::assertIsString($alert->subtitle);
        self::assertStringStartsWith('https://business.didit.me/console/', (string) $alert->url);
        self::assertNotNull($alert->data?->event);
        self::assertNotNull($alert->data->label);
        self::assertNotNull($alert->data->value);
    }

    public function testTheContractExamplesCoverEveryAlertType(): void
    {
        self::assertSame(AlertType::ALL, array_keys(self::examples()));
    }

    /**
     * The alert contract of mintlify-docs #942 (`AlertWebhookPayload` and the
     * `alert.*` entries of `x-webhooks`), which merges together with this SDK
     * change. Until the spec sync brings it into openapi/verification.json,
     * the fixture carries its discriminator mapping and examples exactly as
     * #942 defines them; once it is synced (no change to this file is needed,
     * so the automated spec sync passes), the synced contract must match.
     */
    public function testTheAlertContractMatches(): void
    {
        $contents = file_get_contents(\dirname(__DIR__, 2) . '/openapi/verification.json');
        self::assertIsString($contents);
        $spec = json_decode($contents, true, 512, \JSON_THROW_ON_ERROR);
        $schemas = self::at($spec, 'components', 'schemas');
        $webhooks = self::at($spec, 'x-webhooks');
        $alertWebhooks = array_values(array_filter(array_keys(\is_array($webhooks) ? $webhooks : []), static fn (int|string $name): bool => str_starts_with((string) $name, 'alert.')));
        $synced = (\is_array($schemas) && \array_key_exists('AlertWebhookPayload', $schemas)) || [] !== $alertWebhooks;

        $fixture = self::fixture();
        if ($synced) {
            $mapping = self::at($schemas, 'AlertWebhookPayload', 'discriminator', 'mapping');
            self::assertSame($fixture['mapping'], $mapping, 'the synced AlertWebhookPayload mapping differs from mintlify-docs #942');
            self::assertEqualsCanonicalizing(AlertType::ALL, $alertWebhooks);
            foreach (self::examples() as $type => $example) {
                $syncedExample = self::at($webhooks, $type, 'post', 'requestBody', 'content', 'application/json', 'example');
                self::assertSame(self::sortKeys($example), self::sortKeys($syncedExample), $type);
            }
        }

        // The mapping names one alert class per type, after its schema.
        self::assertSame(AlertType::ALL, array_keys($fixture['mapping']));
        foreach ($fixture['mapping'] as $type => $ref) {
            self::assertSame('#/components/schemas/' . (new \ReflectionClass(self::CLASSES[$type]))->getShortName(), $ref, $type);
            self::assertSame($type, self::examples()[$type]['webhook_type'] ?? null);
        }
    }

    public function testComparingContractExamplesIgnoresKeyOrderOnly(): void
    {
        self::assertSame(self::sortKeys(['b' => 1, 'a' => ['y' => true, 'x' => [2, 1]]]), self::sortKeys(['a' => ['x' => [2, 1], 'y' => true], 'b' => 1]));
        self::assertNotSame(self::sortKeys(['a' => [1, 2]]), self::sortKeys(['a' => [2, 1]]));
        self::assertNotSame(self::sortKeys(['a' => 1]), self::sortKeys(['a' => '1']));
    }

    public function testTypedDataOfTheAlertsThatAddKeys(): void
    {
        $examples = self::examples();

        $refill = Alert::fromPayload($examples[AlertType::BILLING_AUTOREFILL_FAILED]);
        self::assertInstanceOf(BillingAutorefillFailedAlert::class, $refill);
        self::assertInstanceOf(BillingAutorefillFailedAlertData::class, $refill->data);
        self::assertTrue($refill->data->paused);
        self::assertSame(Alert::SEVERITY_CRITICAL, $refill->severity);
        self::assertSame('$50.00', $refill->data->value);

        $degraded = Alert::fromPayload($examples[AlertType::SERVICE_DEGRADED]);
        self::assertInstanceOf(ServiceDegradedAlert::class, $degraded);
        $status = $degraded->data;
        self::assertInstanceOf(ServiceStatusAlertData::class, $status);
        self::assertSame('service_aml_screening', $status->service);
        self::assertSame('degraded', $status->status);
        self::assertSame('degraded', $status->state);
        self::assertSame('00000000-0000-4000-8000-000000000005', $status->incidentId);
        self::assertSame('AML screening', $status->serviceName);
        self::assertSame('', $status->affected);
        self::assertSame('', $status->countryName);
        self::assertSame('2026-11-25T08:00:00+00:00', $status->startedAt?->format(\DATE_ATOM));
        self::assertNull($status->resolvedAt);
        self::assertNull($status->durationMinutes);
        self::assertSame('AML screening is degraded.', $status->title);
        self::assertNotNull($status->body);
        self::assertSame('service_status_down', $status->event);

        $recovered = Alert::fromPayload($examples[AlertType::SERVICE_RECOVERED]);
        self::assertInstanceOf(ServiceRecoveredAlert::class, $recovered);
        self::assertInstanceOf(ServiceStatusAlertData::class, $recovered->data);
        self::assertSame('recovered', $recovered->data->status);
        self::assertSame(15, $recovered->data->durationMinutes);
        self::assertSame('2026-11-25T08:15:00+00:00', $recovered->data->resolvedAt?->format(\DATE_ATOM));

        $ending = Alert::fromPayload($examples[AlertType::BILLING_BANK_CONNECTIONS_ENDING]);
        self::assertNotNull($ending->data);
        self::assertSame('Deadline', $ending->data->label);
        self::assertSame(AlertData::class, $ending->data::class);
    }

    public function testUnknownAlertTypesAndDataKeysStayReadable(): void
    {
        $body = '{"alert_id":"alt_00000000000000ff","created_at":1795594500,"data":{"event":"brand_new","label":"Thing","new_key":{"nested":[1,2]},"value":"#7"},"organization":{"id":"00000000-0000-4000-8000-000000000001","name":"Org","plan":"x"},"severity":"emergency","subtitle":"","title":"New","url":"https://business.didit.me/console/","webhook_type":"alert.brand.new","new_top_level":true}';
        $alert = AlertWebhook::verify($body, self::headers($body), self::SECRET, now: self::NOW);

        self::assertInstanceOf(UnknownAlert::class, $alert);
        self::assertSame('alert.brand.new', $alert->webhookType);
        self::assertSame('emergency', $alert->severity);
        self::assertNotNull($alert->data);
        self::assertSame('brand_new', $alert->data->event);
        self::assertSame(['nested' => [1, 2]], $alert->data['new_key']);
        self::assertSame('x', $alert->organization?->get('plan'));
        self::assertTrue($alert->get('new_top_level'));

        // A known type with an extra data key keeps its class and the key.
        $examples = self::examples();
        $payload = $examples[AlertType::TRANSACTION_HELD];
        \assert(\is_array($payload['data']));
        $payload['data']['risk_score'] = 87;
        $body = self::compact($payload);
        $held = AlertWebhook::verify($body, self::headers($body), self::SECRET, now: self::NOW);
        self::assertInstanceOf(TransactionHeldAlert::class, $held);
        self::assertSame(87, $held->data?->get('risk_score'));
    }

    public function testMissingOrMistypedFieldsReadAsNull(): void
    {
        $alert = Alert::fromPayload(['webhook_type' => AlertType::TEST, 'data' => 'oops', 'organization' => [1], 'created_at' => 'soon']);

        self::assertInstanceOf(TestAlert::class, $alert);
        self::assertNull($alert->alertId);
        self::assertNull($alert->createdAt);
        self::assertNull($alert->data, 'a string data is not an object');
        self::assertNull($alert->organization, 'a list organization is not an object');
        self::assertSame('oops', $alert->get('data'), 'the raw value stays readable');

        $missing = Alert::fromPayload(['webhook_type' => AlertType::TEST]);
        self::assertNull($missing->organization);
        self::assertNull($missing->data);
        self::assertInstanceOf(UnknownAlert::class, Alert::fromPayload([]));

        // An empty object is still an object.
        $empty = Alert::fromPayload(['webhook_type' => AlertType::TEST, 'data' => [], 'organization' => []]);
        self::assertInstanceOf(AlertData::class, $empty->data);
        self::assertNull($empty->data->event);
        self::assertNotNull($empty->organization);
        self::assertNull($empty->organization->id);

        $degraded = Alert::fromPayload(['webhook_type' => AlertType::SERVICE_DEGRADED]);
        self::assertInstanceOf(ServiceDegradedAlert::class, $degraded);
        self::assertNull($degraded->data);
        $degraded = Alert::fromPayload(['webhook_type' => AlertType::SERVICE_DEGRADED, 'data' => ['status' => 7]]);
        self::assertInstanceOf(ServiceStatusAlertData::class, $degraded->data);
        self::assertNull($degraded->data->status);
        $refill = Alert::fromPayload(['webhook_type' => AlertType::BILLING_AUTOREFILL_FAILED, 'data' => ['paused' => 'yes']]);
        self::assertInstanceOf(BillingAutorefillFailedAlertData::class, $refill->data);
        self::assertNull($refill->data->paused);
    }

    public function testChangedBytesAreRejected(): void
    {
        $headers = self::headers(self::TEST_BODY);
        $changed = [
            'a changed value' => str_replace('Team alerts', 'Team alertz', self::TEST_BODY),
            'pretty printed' => json_encode(json_decode(self::TEST_BODY), \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES | \JSON_THROW_ON_ERROR),
            'escaped slashes' => json_encode(json_decode(self::TEST_BODY), \JSON_THROW_ON_ERROR),
            'trailing newline' => self::TEST_BODY . "\n",
            'empty body' => '',
        ];
        foreach ($changed as $label => $body) {
            self::assertNotSame(self::TEST_BODY, $body, $label);
            self::assertRejected(WebhookVerificationException::INVALID_SIGNATURE, static fn () => AlertWebhook::verify($body, $headers, self::SECRET, now: self::NOW));
        }
    }

    public function testTheTimestampIsPartOfTheSignature(): void
    {
        $headers = self::headers(self::TEST_BODY);
        $headers['X-Timestamp'] = (string) (self::TIMESTAMP + 1);

        self::assertRejected(WebhookVerificationException::INVALID_SIGNATURE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, now: self::NOW));
    }

    public function testInvalidSignaturesAreRejected(): void
    {
        $valid = self::sign(self::TEST_BODY);
        $invalid = [
            'wrong secret' => self::sign(self::TEST_BODY, 'whsec_test_someone_else'),
            'unprefixed secret' => self::UNPREFIXED_SIGNATURE,
            'uppercase hex' => strtoupper($valid),
            'truncated' => substr($valid, 0, 63),
            'padded with a prefix' => 'sha256=' . $valid,
            'not hex' => str_repeat('z', 64),
            'padded with spaces' => " {$valid} ",
            'trailing tab' => "{$valid}\t",
            'two comma-separated values' => str_repeat('0', 64) . ',' . $valid,
            'only whitespace' => '   ',
        ];
        foreach ($invalid as $label => $signature) {
            $headers = ['X-Timestamp' => (string) self::TIMESTAMP, 'X-Signature-V2' => $signature];
            self::assertRejected(WebhookVerificationException::INVALID_SIGNATURE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, now: self::NOW));
        }
    }

    public function testOnlyXSignatureV2Counts(): void
    {
        // A verification-webhook style X-Signature over the raw body is not an alert signature.
        $headers = ['X-Timestamp' => (string) self::TIMESTAMP, 'X-Signature' => hash_hmac('sha256', self::TEST_BODY, self::SECRET)];
        self::assertRejected(WebhookVerificationException::MISSING_SIGNATURE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, now: self::NOW));

        $headers['X-Signature-V2'] = '';
        self::assertRejected(WebhookVerificationException::MISSING_SIGNATURE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, now: self::NOW));
        $headers['X-Signature-V2'] = [];
        self::assertRejected(WebhookVerificationException::MISSING_SIGNATURE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, now: self::NOW));

        // And the verification webhook verifier does not accept a genuine alert.
        self::assertRejected(WebhookVerificationException::MISSING_TIMESTAMP, static fn () => Webhook::verify(self::TEST_BODY, self::headers(self::TEST_BODY), self::SECRET, now: self::NOW));
    }

    public function testStaleAndFutureTimestampsAreRejectedBeforeTheSignatureOrBody(): void
    {
        // An unparseable body and a wrong signature: the timestamp check still answers first.
        $headers = ['X-Signature-V2' => str_repeat('0', 64)];
        foreach ([self::NOW - 301, self::NOW + 301] as $timestamp) {
            $headers['X-Timestamp'] = (string) $timestamp;
            self::assertRejected(WebhookVerificationException::TIMESTAMP_OUT_OF_TOLERANCE, static fn () => AlertWebhook::verify('not json', $headers, self::SECRET, now: self::NOW));
        }

        // Exactly five minutes away is still accepted.
        foreach ([self::NOW - 300, self::NOW + 300] as $timestamp) {
            $headers = self::headers(self::TEST_BODY, $timestamp);
            self::assertInstanceOf(TestAlert::class, AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, now: self::NOW));
        }

        $headers = self::headers(self::TEST_BODY, self::NOW - 61);
        self::assertRejected(WebhookVerificationException::TIMESTAMP_OUT_OF_TOLERANCE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, tolerance: 60, now: self::NOW));
        self::assertInstanceOf(TestAlert::class, AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, tolerance: 61, now: self::NOW));
    }

    public function testMissingOrMalformedTimestampsAreRejected(): void
    {
        $signature = self::sign(self::TEST_BODY);
        $malformed = [null, '', 'abc', '-1795594502', '+1795594502', '1795594502.5', ' 1795594502', '1795594502 ', "1795594502\t", "1795594502\n", '1795594502,1795594502', '1e9', '١٧٩٥٥٩٤٥٠٢'];
        foreach ($malformed as $timestamp) {
            $headers = ['X-Signature-V2' => $signature];
            if (null !== $timestamp) {
                $headers['X-Timestamp'] = $timestamp;
            }
            self::assertRejected(WebhookVerificationException::MISSING_TIMESTAMP, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, now: self::NOW));
        }
    }

    public function testTheTimestampHeaderIsCheckedAsReceived(): void
    {
        $signature = self::sign(self::TEST_BODY);

        // A repeated header is not one timestamp.
        $headers = ['X-Timestamp' => [(string) self::TIMESTAMP, (string) self::TIMESTAMP], 'X-Signature-V2' => $signature];
        self::assertRejected(WebhookVerificationException::MISSING_TIMESTAMP, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, now: self::NOW));

        // Digits only, any length: too many digits for an integer is out of tolerance, not an overflow.
        foreach (['17955945020000000000', str_repeat('9', 40)] as $timestamp) {
            $headers = ['X-Timestamp' => $timestamp, 'X-Signature-V2' => $signature];
            self::assertRejected(WebhookVerificationException::TIMESTAMP_OUT_OF_TOLERANCE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, now: self::NOW));
        }

        // Leading zeros are digits too; the signature covers the header as sent.
        $padded = '000' . self::TIMESTAMP;
        $headers = ['X-Timestamp' => $padded, 'X-Signature-V2' => hash_hmac('sha256', $padded . '.' . self::TEST_BODY, self::SECRET)];
        self::assertInstanceOf(TestAlert::class, AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, now: self::NOW));
    }

    public function testTheChecksRunInOrder(): void
    {
        $order = [
            // missing timestamp beats everything else
            [WebhookVerificationException::MISSING_TIMESTAMP, 'not json', ['X-Timestamp' => 'x', 'X-Signature-V2' => 'bad']],
            // a stale timestamp beats a missing signature
            [WebhookVerificationException::TIMESTAMP_OUT_OF_TOLERANCE, 'not json', ['X-Timestamp' => '1']],
            // a missing signature beats an invalid body
            [WebhookVerificationException::MISSING_SIGNATURE, 'not json', ['X-Timestamp' => (string) self::TIMESTAMP]],
            // an unsigned body that is not JSON is an invalid signature, not an invalid payload
            [WebhookVerificationException::INVALID_SIGNATURE, 'not json', ['X-Timestamp' => (string) self::TIMESTAMP, 'X-Signature-V2' => str_repeat('0', 64)]],
            // a signed body that is not JSON is an invalid payload
            [WebhookVerificationException::INVALID_PAYLOAD, 'not json', self::headers('not json')],
        ];
        foreach ($order as [$reason, $body, $headers]) {
            self::assertRejected($reason, static fn () => AlertWebhook::verify($body, $headers, self::SECRET, now: self::NOW));
        }
    }

    public function testTheClockIsTheDefault(): void
    {
        $now = time();
        $alert = AlertWebhook::verify(self::TEST_BODY, self::headers(self::TEST_BODY, $now), self::SECRET);

        self::assertInstanceOf(TestAlert::class, $alert);
    }

    public function testAValidSignatureOnANonObjectBodyIsAnInvalidPayload(): void
    {
        $bodies = ['[1,2]', '"text"', 'not json', '{"a":', '[]', '{}', '{"webhook_type":7}', '{"webhook_type":null}', '{"webhook_type":1.5}', '{"webhook_type":99999999999999999999999}', '{"webhook_type":["alert.test"]}', "{\"webhook_type\":\"alert.test\",\"title\":\"\xff\"}"];
        foreach ($bodies as $body) {
            self::assertRejected(WebhookVerificationException::INVALID_PAYLOAD, static fn () => AlertWebhook::verify($body, self::headers($body), self::SECRET, now: self::NOW));
        }
        self::assertInstanceOf(UnknownAlert::class, AlertWebhook::verify('{"webhook_type":"x"}', self::headers('{"webhook_type":"x"}'), self::SECRET, now: self::NOW));
    }

    public function testAnEmptyJsonListIsNotAnObject(): void
    {
        $lists = '{"data":[],"organization":[],"webhook_type":"alert.test"}';
        $alert = AlertWebhook::verify($lists, self::headers($lists), self::SECRET, now: self::NOW);
        self::assertNull($alert->data);
        self::assertNull($alert->organization);
        self::assertSame([], $alert->get('data'), 'the raw value stays readable');

        $objects = '{"data":{},"organization":{},"webhook_type":"alert.service.degraded"}';
        $alert = AlertWebhook::verify($objects, self::headers($objects), self::SECRET, now: self::NOW);
        self::assertInstanceOf(ServiceStatusAlertData::class, $alert->data);
        self::assertNull($alert->data->status);
        self::assertNotNull($alert->organization);
        self::assertNull($alert->organization->id);

        $mistyped = '{"data":"oops","organization":null,"webhook_type":"alert.test"}';
        $alert = AlertWebhook::verify($mistyped, self::headers($mistyped), self::SECRET, now: self::NOW);
        self::assertNull($alert->data);
        self::assertNull($alert->organization);

        // Large numbers elsewhere stay lossless.
        $big = '{"data":{"event":"x","value":99999999999999999999999},"webhook_type":"alert.test"}';
        $alert = AlertWebhook::verify($big, self::headers($big), self::SECRET, now: self::NOW);
        self::assertSame('99999999999999999999999', $alert->data?->get('value'));

        // The next fromPayload() call is not affected by an earlier verify().
        self::assertNotNull(Alert::fromPayload(['webhook_type' => AlertType::TEST, 'data' => []])->data);
    }

    public function testTheJsonTypeIsReadFromTheBodyWhateverTheKeyNames(): void
    {
        // A key starting with a NUL byte cannot be a PHP object property, so
        // the JSON types must not depend on decoding the body as objects.
        $nul = '{"\u0000extra":{"a":[1,{"b":"}"}]},"data":[],"organization":[],"webhook_type":"alert.test"}';
        $alert = AlertWebhook::verify($nul, self::headers($nul), self::SECRET, now: self::NOW);
        self::assertInstanceOf(TestAlert::class, $alert);
        self::assertNull($alert->data);
        self::assertNull($alert->organization);
        self::assertSame(['a' => [1, ['b' => '}']]], $alert->get("\0extra"));

        $objects = " {\"\\u0000\":1, \"data\" : {\"event\":\"x\"} ,\n\"organization\":{},\"webhook_type\":\"alert.test\"} ";
        $alert = AlertWebhook::verify($objects, self::headers($objects), self::SECRET, now: self::NOW);
        self::assertSame('x', $alert->data?->event);
        self::assertNotNull($alert->organization);

        // An escaped key name is the same key, and the last repeated key wins.
        $escaped = '{"d\u0061ta":[],"organization":{},"organization":[],"webhook_type":7,"webhook_type":"alert.test"}';
        $alert = AlertWebhook::verify($escaped, self::headers($escaped), self::SECRET, now: self::NOW);
        self::assertNull($alert->data);
        self::assertNull($alert->organization);

        $bodies = [
            '{"\u0000":true,"webhook_type":99999999999999999999999}',
            '{"\u0000":true,"webhook_type":-1e400}',
            '{"webhook_type":"alert.test","\u0000":true,"webhook_type":false}',
            '{"webhook_type":"alert.test","x":{"webhook_type":"y"},"webhook_type":null}',
        ];
        foreach ($bodies as $body) {
            self::assertRejected(WebhookVerificationException::INVALID_PAYLOAD, static fn () => AlertWebhook::verify($body, self::headers($body), self::SECRET, now: self::NOW));
        }
        $nested = '{"x":{"webhook_type":7},"y":["webhook_type",1],"webhook_type":"alert.test"}';
        self::assertInstanceOf(TestAlert::class, AlertWebhook::verify($nested, self::headers($nested), self::SECRET, now: self::NOW));
    }

    public function testAnEmptySignatureNextToAValidOneIsARepeatedHeader(): void
    {
        $signature = self::sign(self::TEST_BODY);
        foreach ([['', $signature], [$signature, ''], [$signature, $signature]] as $values) {
            $headers = ['X-Timestamp' => (string) self::TIMESTAMP, 'X-Signature-V2' => $values];
            self::assertRejected(WebhookVerificationException::INVALID_SIGNATURE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, now: self::NOW));
        }
        $headers = ['X-Timestamp' => (string) self::TIMESTAMP, 'X-Signature-V2' => ['', '']];
        self::assertRejected(WebhookVerificationException::MISSING_SIGNATURE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, now: self::NOW));
    }

    public function testTheTimestampRangeIsThePlatformIntegerLimit(): void
    {
        $max = (string) \PHP_INT_MAX;
        $headers = self::signedAt($max);
        self::assertInstanceOf(TestAlert::class, AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, tolerance: 0, now: \PHP_INT_MAX));

        // A timestamp past the largest integer is compared as a decimal: on
        // 32-bit PHP, 2147483648 is one second after 2147483647.
        $next = self::sum($max, '1');
        $headers = self::signedAt($next);
        self::assertInstanceOf(TestAlert::class, AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, now: \PHP_INT_MAX));
        self::assertInstanceOf(TestAlert::class, AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, tolerance: 1, now: \PHP_INT_MAX));
        self::assertRejected(WebhookVerificationException::TIMESTAMP_OUT_OF_TOLERANCE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, tolerance: 0, now: \PHP_INT_MAX));
        self::assertInstanceOf(TestAlert::class, AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, tolerance: 301, now: \PHP_INT_MAX - 300));
        self::assertRejected(WebhookVerificationException::TIMESTAMP_OUT_OF_TOLERANCE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, now: \PHP_INT_MAX - 300));
        self::assertRejected(WebhookVerificationException::TIMESTAMP_OUT_OF_TOLERANCE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, tolerance: \PHP_INT_MAX, now: -1));
        $headers = self::signedAt('000' . $next);
        self::assertInstanceOf(TestAlert::class, AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, tolerance: 1, now: \PHP_INT_MAX));

        // The sum of now and the tolerance does not overflow either.
        $double = self::sum($max, $max);
        $headers = self::signedAt($double);
        self::assertInstanceOf(TestAlert::class, AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, tolerance: \PHP_INT_MAX, now: \PHP_INT_MAX));
        $headers = self::signedAt(self::sum($double, '1'));
        self::assertRejected(WebhookVerificationException::TIMESTAMP_OUT_OF_TOLERANCE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, tolerance: \PHP_INT_MAX, now: \PHP_INT_MAX));
        $headers = self::signedAt(str_repeat('9', 20));
        self::assertRejected(WebhookVerificationException::TIMESTAMP_OUT_OF_TOLERANCE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, tolerance: \PHP_INT_MAX, now: \PHP_INT_MAX));

        // Distances that do not fit an integer do not overflow.
        $headers = self::signedAt($max);
        self::assertRejected(WebhookVerificationException::TIMESTAMP_OUT_OF_TOLERANCE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, tolerance: \PHP_INT_MAX, now: \PHP_INT_MIN));
        $headers = self::signedAt('0');
        self::assertInstanceOf(TestAlert::class, AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, tolerance: 5, now: -5));
        self::assertRejected(WebhookVerificationException::TIMESTAMP_OUT_OF_TOLERANCE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, tolerance: 4, now: -5));
        self::assertInstanceOf(TestAlert::class, AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, tolerance: \PHP_INT_MAX, now: \PHP_INT_MAX));
    }

    public function testANineteenDigitTimestampFitsOn64BitPhp(): void
    {
        if (\PHP_INT_SIZE < 8) {
            self::markTestSkipped('A 19-digit timestamp is larger than the integer limit of 32-bit PHP.');
        }
        $timestamp = '1000000000000000000';
        self::assertInstanceOf(TestAlert::class, AlertWebhook::verify(self::TEST_BODY, self::signedAt($timestamp), self::SECRET, tolerance: 0, now: (int) $timestamp));
    }

    public function testHeadersInAnyShape(): void
    {
        $signature = self::sign(self::TEST_BODY);
        $shapes = [
            'lower case' => ['x-timestamp' => (string) self::TIMESTAMP, 'x-signature-v2' => $signature],
            'lists, as Symfony and Laravel give them' => ['x-timestamp' => [(string) self::TIMESTAMP], 'x-signature-v2' => [$signature]],
            'mixed case' => ['X-TIMESTAMP' => (string) self::TIMESTAMP, 'x-Signature-V2' => $signature],
        ];
        foreach ($shapes as $label => $headers) {
            self::assertInstanceOf(TestAlert::class, AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, now: self::NOW), $label);
        }

        $request = new ServerRequest('POST', '/alerts', ['X-Timestamp' => (string) self::TIMESTAMP, 'X-Signature-V2' => $signature], self::TEST_BODY);
        self::assertInstanceOf(TestAlert::class, AlertWebhook::verify((string) $request->getBody(), $request, self::SECRET, now: self::NOW));
    }

    public function testASecretListAcceptsAnyOfItsSecrets(): void
    {
        $headers = self::headers(self::TEST_BODY);

        self::assertInstanceOf(TestAlert::class, AlertWebhook::verify(self::TEST_BODY, $headers, ['whsec_test_new_one', self::SECRET], now: self::NOW));
        self::assertRejected(WebhookVerificationException::INVALID_SIGNATURE, static fn () => AlertWebhook::verify(self::TEST_BODY, $headers, ['whsec_test_new_one'], now: self::NOW));
    }

    public function testConfigurationErrors(): void
    {
        $headers = self::headers(self::TEST_BODY);
        foreach (['', [], ['']] as $secret) {
            try {
                AlertWebhook::verify(self::TEST_BODY, $headers, $secret, now: self::NOW);
                self::fail('an empty secret is accepted');
            } catch (ConfigurationException) {
                $this->addToAssertionCount(1);
            }
        }

        $this->expectException(ConfigurationException::class);
        AlertWebhook::verify(self::TEST_BODY, $headers, self::SECRET, tolerance: -1, now: self::NOW);
    }

    public function testTheClientsWebhooksResourceVerifiesAlerts(): void
    {
        $http = new MockHttpClient();
        $didit = new DiditClient(apiKey: 'sk_test_' . bin2hex(random_bytes(16)), httpClient: $http, requestFactory: new HttpFactory(), streamFactory: new HttpFactory());

        self::assertInstanceOf(TestAlert::class, $didit->webhooks->verifyAlert(self::TEST_BODY, self::headers(self::TEST_BODY), self::SECRET, now: self::NOW));
        $headers = self::headers(self::TEST_BODY . ' ');
        self::assertRejected(WebhookVerificationException::INVALID_SIGNATURE, static fn () => $didit->webhooks->verifyAlert(self::TEST_BODY, $headers, self::SECRET, now: self::NOW));
        self::assertSame([], $http->requests, 'verification never touches the network');
    }

    /**
     * @return array<string, string>
     */
    private static function headers(string $body, int $timestamp = self::TIMESTAMP): array
    {
        return ['X-Timestamp' => (string) $timestamp, 'X-Signature-V2' => self::sign($body, self::SECRET, $timestamp)];
    }

    /**
     * @return array<string, string>
     */
    private static function signedAt(string $timestamp): array
    {
        return ['X-Timestamp' => $timestamp, 'X-Signature-V2' => hash_hmac('sha256', $timestamp . '.' . self::TEST_BODY, self::SECRET)];
    }

    /** The sum of two non-negative decimals, computed digit by digit so it never overflows. */
    private static function sum(string $a, string $b): string
    {
        $width = max(\strlen($a), \strlen($b)) + 1;
        $result = str_repeat('0', $width);
        $a = str_pad($a, $width, '0', \STR_PAD_LEFT);
        $b = str_pad($b, $width, '0', \STR_PAD_LEFT);
        $carry = 0;
        for ($i = $width - 1; $i >= 0; --$i) {
            $digit = (int) $a[$i] + (int) $b[$i] + $carry;
            $result[$i] = (string) ($digit % 10);
            $carry = intdiv($digit, 10);
        }

        return ltrim($result, '0');
    }

    private static function sign(string $body, string $secret = self::SECRET, int $timestamp = self::TIMESTAMP): string
    {
        return hash_hmac('sha256', $timestamp . '.' . $body, $secret);
    }

    /**
     * Compact JSON with sorted keys, as Didit sends alerts.
     *
     * @param array<string, mixed> $payload
     */
    private static function compact(array $payload): string
    {
        $sort = static function (mixed $value) use (&$sort): mixed {
            if (\is_array($value) && !array_is_list($value)) {
                ksort($value, \SORT_STRING);

                return array_map($sort, $value);
            }

            return $value;
        };

        return json_encode($sort($payload), \JSON_UNESCAPED_SLASHES | \JSON_UNESCAPED_UNICODE | \JSON_THROW_ON_ERROR);
    }

    /**
     * The published example of every alert type, from openapi-25.json.
     *
     * @return array<string, array<string, mixed>>
     */
    private static function examples(): array
    {
        /** @var array<string, array<string, mixed>> $examples */
        $examples = self::fixture()['examples'];

        return $examples;
    }

    /**
     * @return array{source: string, mapping: array<string, string>, examples: array<string, mixed>}
     */
    private static function fixture(): array
    {
        $contents = file_get_contents(__DIR__ . '/fixtures/alert-examples.json');
        self::assertIsString($contents);
        /** @var array{source: string, mapping: array<string, string>, examples: array<string, mixed>} $fixture */
        $fixture = json_decode($contents, true, 512, \JSON_THROW_ON_ERROR);

        return $fixture;
    }

    /**
     * Decoded JSON with every object's keys sorted, recursively; list order
     * and scalar types are kept.
     */
    private static function sortKeys(mixed $value): mixed
    {
        if (!\is_array($value)) {
            return $value;
        }
        if (!array_is_list($value)) {
            ksort($value, \SORT_STRING);
        }

        return array_map(self::sortKeys(...), $value);
    }

    /**
     * The value at a path of keys in decoded JSON, or null when it is absent.
     */
    private static function at(mixed $value, string ...$path): mixed
    {
        foreach ($path as $key) {
            if (!\is_array($value) || !\array_key_exists($key, $value)) {
                return null;
            }
            $value = $value[$key];
        }

        return $value;
    }

    /**
     * @param callable(): mixed $call
     */
    private static function assertRejected(string $reason, callable $call): void
    {
        try {
            $call();
        } catch (WebhookVerificationException $e) {
            self::assertSame($reason, $e->reason, $e->getMessage());

            return;
        }
        self::fail("expected a WebhookVerificationException with reason {$reason}");
    }
}
