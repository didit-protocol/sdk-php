<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

use Didit\Core\BaseModel;
use Didit\Core\Hydrate;

/**
 * The `data` of an alert. Keys some alert types add, and keys this SDK
 * version does not know, stay readable through `toArray()`, `get()` and
 * array access.
 *
 * @phpstan-consistent-constructor
 */
class AlertData extends BaseModel
{
    /** The event key, for example `session_in_review`. */
    public readonly ?string $event;

    /** English label of what the alert is about, for example `Session`. */
    public readonly ?string $label;

    /** Display value for the label, for example `#1042`. */
    public readonly ?string $value;

    /**
     * @param array<string, mixed> $data the decoded JSON object
     */
    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->event = Hydrate::string($data['event'] ?? null);
        $this->label = Hydrate::string($data['label'] ?? null);
        $this->value = Hydrate::string($data['value'] ?? null);
    }
}
