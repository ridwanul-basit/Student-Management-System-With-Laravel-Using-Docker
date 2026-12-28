<?php

namespace App\Listeners;

use App\Events\SensitiveActionPerformed;
use App\Models\AuditLog;
use Illuminate\Contracts\Queue\ShouldQueue;

class StoreAuditLog implements ShouldQueue
{
    public function handle(SensitiveActionPerformed $event): void
    {
        AuditLog::create([
            'actor_id' => $event->actorId,
            'action' => $event->action,
            'resource_type' => $event->resourceType,
            'resource_id' => $event->resourceId,
            'metadata' => $event->metadata,
            'ip_address' => $event->ipAddress,
            'user_agent' => $event->userAgent,
            'occurred_at' => now(),
        ]);
    }
}
