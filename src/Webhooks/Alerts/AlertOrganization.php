<?php

declare(strict_types=1);

namespace Didit\Webhooks\Alerts;

use Didit\Core\BaseModel;
use Didit\Core\Hydrate;

/**
 * The organization an alert belongs to.
 */
final class AlertOrganization extends BaseModel
{
    /** Organization id (a UUID). */
    public readonly ?string $id;

    /** Organization name; can be empty. */
    public readonly ?string $name;

    /**
     * @param array<string, mixed> $data the decoded JSON object
     */
    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->id = Hydrate::string($data['id'] ?? null);
        $this->name = Hydrate::string($data['name'] ?? null);
    }
}
