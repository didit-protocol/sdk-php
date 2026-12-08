<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

use Didit\Webhooks\Alert;

/**
 * `alert.test`: sent with the destination's Send test button.
 *
 * @extends Alert<AlertData>
 */
final class TestAlert extends Alert
{
}
