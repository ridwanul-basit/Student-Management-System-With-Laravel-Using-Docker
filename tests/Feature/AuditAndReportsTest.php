<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditAndReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_sensitive_action_is_recorded_as_audit_log(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);
        app(AuditService::class)->record(
            'student.created',
            'Student',
            123,
            ['student_number' => 'SMS-2026-000123'],
        );

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $user->id,
            'action' => 'student.created',
            'resource_type' => 'Student',
            'resource_id' => 123,
        ]);
    }

    public function test_ordinary_user_cannot_view_audit_logs(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/audit-logs')
            ->assertForbidden();
    }

    public function test_audit_model_keeps_metadata_without_secrets(): void
    {
        $log = AuditLog::create([
            'actor_id' => null,
            'action' => 'payment.recorded',
            'resource_type' => 'Payment',
            'resource_id' => 9,
            'metadata' => ['amount' => '100.00'],
            'ip_address' => '127.0.0.1',
            'occurred_at' => now(),
        ]);

        $this->assertSame('100.00', $log->metadata['amount']);
        $this->assertArrayNotHasKey('password', $log->metadata);
    }
}
