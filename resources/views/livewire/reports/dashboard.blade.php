<div>
    <div class="mb-6 flex items-center justify-between"><div><h1 class="text-2xl font-bold text-slate-950">Reports</h1><p class="mt-1 text-sm text-slate-500">Authorized operational summaries</p></div><button type="button" wire:click="exportStudents" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Export Students CSV</button></div>
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Students</p><p class="mt-2 text-2xl font-bold">{{ $studentCount }}</p></div>
        <div class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Outstanding Fees</p><p class="mt-2 text-2xl font-bold">{{ $outstandingCount }}</p></div>
        <div class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Payments Collected</p><p class="mt-2 text-2xl font-bold">{{ number_format((float) $collectionTotal, 2) }}</p></div>
    </div>
</div>
