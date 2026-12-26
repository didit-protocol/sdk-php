<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

use Didit\Webhooks\Alert;

/**
 * `alert.aml.monitoring_hit`: ongoing AML monitoring found a new hit.
 *
 * @extends Alert<AlertData>
 */
final class AmlMonitoringHitAlert extends Alert
{
}
