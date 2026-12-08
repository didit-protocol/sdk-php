<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

use Didit\Webhooks\Alert;

/**
 * A service status alert: `alert.service.degraded` or
 * `alert.service.recovered`. `$data` is the incident.
 *
 * @extends Alert<ServiceStatusAlertData>
 */
abstract class ServiceStatusAlert extends Alert
{
    protected function dataFrom(array $data): ServiceStatusAlertData
    {
        return new ServiceStatusAlertData($data);
    }
}
