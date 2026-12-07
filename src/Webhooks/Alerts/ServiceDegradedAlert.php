<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

/**
 * `alert.service.degraded`: a service the organization uses is degraded or down (`serviceStatus->status`).
 */
final class ServiceDegradedAlert extends ServiceStatusAlert
{
}
