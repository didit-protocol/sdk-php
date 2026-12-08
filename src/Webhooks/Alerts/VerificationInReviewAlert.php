<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

use Didit\Webhooks\Alert;

/**
 * `alert.verification.in_review`: a verification was completed and flagged for manual review.
 *
 * @extends Alert<AlertData>
 */
final class VerificationInReviewAlert extends Alert
{
}
