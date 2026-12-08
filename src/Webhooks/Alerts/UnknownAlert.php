<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

use Didit\Webhooks\Alert;

/**
 * An alert whose `webhook_type` this SDK version does not know. The whole
 * payload stays readable through `toArray()`, `get()` and array access.
 *
 * @extends Alert<AlertData>
 */
final class UnknownAlert extends Alert
{
}
