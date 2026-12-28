<div>
    <div class="mb-6"><h1 class="text-2xl font-bold text-slate-950">Audit Logs</h1><p class="mt-1 text-sm text-slate-500">Immutable history of sensitive application actions</p></div>
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 p-4"><input type="search" wire:model.live.debounce.300ms="search" placeholder="Search action or resource..." class="w-full max-w-md rounded-lg border border-slate-300 px-3 py-2"></div>
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Time</th><th class="px-4 py-3">Actor</th><th class="px-4 py-3">Action</th><th class="px-4 py-3">Resource</th></tr></thead>
            <tbody class="divide-y divide-slate-100">@forelse($logs as $log)<tr><td class="px-4 py-3">{{ $log->occurred_at->format('Y-m-d H:i:s') }}</td><td class="px-4 py-3">{{ $log->actor?->email ?: 'System' }}</td><td class="px-4 py-3 font-medium">{{ $log->action }}</td><td class="px-4 py-3">{{ $log->resource_type }}{{ $log->resource_id ? '#'.$log->resource_id : '' }}</td></tr>@empty<tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">No audit logs found.</td></tr>@endforelse</tbody>
        </table>
        <div class="border-t border-slate-100 p-4">{{ $logs->links() }}</div>
    </div>
</div>
