<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

use Didit\Webhooks\Alert;

/**
 * A service status alert: `alert.service.degraded` or `alert.service.recovered`.
 */
abstract class ServiceStatusAlert extends Alert
{
    /** The incident: the same object as `$data`, typed. */
    public readonly ServiceStatusAlertData $serviceStatus;

    /**
     * @param array<string, mixed> $payload the decoded JSON body
     */
    public function __construct(array $payload)
    {
        parent::__construct($payload);
        $data = $this->data;
        $this->serviceStatus = $data instanceof ServiceStatusAlertData ? $data : new ServiceStatusAlertData($data->toArray());
    }

    protected static function dataFrom(array $data): AlertData
    {
        return new ServiceStatusAlertData($data);
    }
}
