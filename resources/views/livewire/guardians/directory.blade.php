<div>
    <div class="mb-6 flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-slate-950">Guardians</h1><p class="mt-1 text-sm text-slate-500">Guardian contacts and student relationships</p></div>
        @can('users.manage')
            <button type="button" wire:click="create" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Add guardian</button>
        @endcan
    </div>
    @if (session('success'))<div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>@endif
    @if ($showForm)
        <div class="mb-6 rounded-xl border border-slate-200 bg-white p-6">
            <div class="grid gap-4 md:grid-cols-2">
                <div><label class="mb-1 block text-sm font-medium">Name</label><input wire:model="name" class="w-full rounded-lg border border-slate-300 px-3 py-2"></div>
                <div><label class="mb-1 block text-sm font-medium">Email</label><input type="email" wire:model="email" class="w-full rounded-lg border border-slate-300 px-3 py-2"></div>
                <div><label class="mb-1 block text-sm font-medium">Phone</label><input wire:model="phone" class="w-full rounded-lg border border-slate-300 px-3 py-2"></div>
                <div><label class="mb-1 block text-sm font-medium">Linked student</label><select wire:model="student_id" class="w-full rounded-lg border border-slate-300 px-3 py-2"><option value="">None</option>@foreach($students as $student)<option value="{{ $student->id }}">{{ $student->first_name }} {{ $student->last_name }} ({{ $student->student_number }})</option>@endforeach</select></div>
                <div><label class="mb-1 block text-sm font-medium">Relationship</label><input wire:model="relationship" class="w-full rounded-lg border border-slate-300 px-3 py-2"></div>
            </div>
            @foreach (['name','email','student_id','relationship'] as $field)@error($field)<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror@endforeach
            <div class="mt-5 flex gap-3"><button type="button" wire:click="save" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Save</button><button type="button" wire:click="$set('showForm', false)" class="rounded-lg border border-slate-300 px-4 py-2 text-sm">Cancel</button></div>
        </div>
    @endif
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 p-4"><input type="search" wire:model.live.debounce.300ms="search" placeholder="Search guardians..." class="w-full max-w-md rounded-lg border border-slate-300 px-3 py-2"></div>
        <table class="w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Linked students</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse($guardians as $guardian)<tr><td class="px-4 py-3 font-medium">{{ $guardian->name }}</td><td class="px-4 py-3">{{ $guardian->email ?: '—' }}</td><td class="px-4 py-3">{{ $guardian->students_count }}</td></tr>@empty<tr><td colspan="3" class="px-4 py-10 text-center text-slate-500">No guardians found.</td></tr>@endforelse</tbody></table>
        <div class="border-t border-slate-100 p-4">{{ $guardians->links() }}</div>
    </div>
</div>
