<?php

namespace App\Services;

use App\Events\SensitiveActionPerformed;

class AuditService
{
    public function record(
        string $action,
        string $resourceType,
        ?int $resourceId = null,
        array $metadata = [],
        ?int $actorId = null,
    ): void {
        SensitiveActionPerformed::dispatch(
            $actorId ?? auth()->id(),
            $action,
            $resourceType,
            $resourceId,
            $metadata,
            request()->ip(),
            substr((string) request()->userAgent(), 0, 255),
        );
    }
}
