<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

use Didit\Core\Hydrate;

/**
 * The `data` of `alert.service.degraded` and `alert.service.recovered`: the
 * incident, as the public service status feed (`GET /v3/status/`) reports it.
 */
final class ServiceStatusAlertData extends AlertData
{
    /** Service key from `GET /v3/status/`, for example `service_aml_screening`. */
    public readonly ?string $service;

    /** `degraded` or `down` on `alert.service.degraded`, `recovered` on `alert.service.recovered`. */
    public readonly ?string $status;

    /** Incident id from `GET /v3/status/`. */
    public readonly ?string $incidentId;

    /** English service name. */
    public readonly ?string $serviceName;

    /** Incident state, `degraded` or `down`; a resolved incident keeps its last state. */
    public readonly ?string $state;

    /** Affected scope, such as a registry; can be empty. */
    public readonly ?string $affected;

    /** Affected country in English; can be empty. */
    public readonly ?string $countryName;

    /** When the incident started. */
    public readonly ?\DateTimeImmutable $startedAt;

    /** When the incident ended; null while it is open. */
    public readonly ?\DateTimeImmutable $resolvedAt;

    /** Whole minutes from start to recovery; null while the incident is open. */
    public readonly ?int $durationMinutes;

    /** English incident headline. */
    public readonly ?string $title;

    /** English incident description. */
    public readonly ?string $body;

    /**
     * @param array<string, mixed> $data the decoded JSON object
     */
    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->service = Hydrate::string($data['service'] ?? null);
        $this->status = Hydrate::string($data['status'] ?? null);
        $this->incidentId = Hydrate::string($data['incident_id'] ?? null);
        $this->serviceName = Hydrate::string($data['service_name'] ?? null);
        $this->state = Hydrate::string($data['state'] ?? null);
        $this->affected = Hydrate::string($data['affected'] ?? null);
        $this->countryName = Hydrate::string($data['country_name'] ?? null);
        $this->startedAt = Hydrate::dateTime($data['started_at'] ?? null);
        $this->resolvedAt = Hydrate::dateTime($data['resolved_at'] ?? null);
        $this->durationMinutes = Hydrate::int($data['duration_minutes'] ?? null);
        $this->title = Hydrate::string($data['title'] ?? null);
        $this->body = Hydrate::string($data['body'] ?? null);
    }
}
