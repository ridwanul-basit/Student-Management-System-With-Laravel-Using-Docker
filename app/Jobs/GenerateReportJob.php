<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GenerateReportJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $reportType,
        public readonly ?int $actorId = null,
    ) {}

    public function handle(): void
    {
        // Report generation will write to configured storage in a later report phase.
    }
}
