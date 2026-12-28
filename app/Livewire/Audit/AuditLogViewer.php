<?php

namespace App\Livewire\Audit;

use App\Models\AuditLog;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class AuditLogViewer extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render(): View
    {
        abort_unless(auth()->user()->can('audit-logs.view'), 403);

        return view('livewire.audit.viewer', [
            'logs' => AuditLog::query()
                ->with('actor')
                ->where(function ($query) {
                    $query->where('action', 'like', "%{$this->search}%")
                        ->orWhere('resource_type', 'like', "%{$this->search}%");
                })
                ->latest('occurred_at')
                ->paginate(20),
        ]);
    }
}
