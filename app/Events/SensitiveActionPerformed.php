<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SensitiveActionPerformed
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly ?int $actorId,
        public readonly string $action,
        public readonly string $resourceType,
        public readonly ?int $resourceId,
        public readonly array $metadata = [],
        public readonly ?string $ipAddress = null,
        public readonly ?string $userAgent = null,
    ) {}
}
