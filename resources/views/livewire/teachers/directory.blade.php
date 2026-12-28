<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-950">Teachers</h1>
            <p class="mt-1 text-sm text-slate-500">Employee registration and qualification management</p>
        </div>
        @can('teachers.manage')
            <button type="button" wire:click="create" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Add teacher</button>
        @endcan
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
    @endif

    @if ($showForm)
        <div class="mb-6 rounded-xl border border-slate-200 bg-white p-6">
            <h2 class="mb-4 text-lg font-semibold">New teacher</h2>
            <div class="grid gap-4 md:grid-cols-2">
                <div><label class="mb-1 block text-sm font-medium">First name</label><input wire:model="first_name" class="w-full rounded-lg border border-slate-300 px-3 py-2"></div>
                <div><label class="mb-1 block text-sm font-medium">Last name</label><input wire:model="last_name" class="w-full rounded-lg border border-slate-300 px-3 py-2"></div>
                <div><label class="mb-1 block text-sm font-medium">Email</label><input type="email" wire:model="email" class="w-full rounded-lg border border-slate-300 px-3 py-2"></div>
                <div><label class="mb-1 block text-sm font-medium">Phone</label><input wire:model="phone" class="w-full rounded-lg border border-slate-300 px-3 py-2"></div>
                <div class="md:col-span-2"><label class="mb-1 block text-sm font-medium">Qualification</label><input wire:model="qualification" class="w-full rounded-lg border border-slate-300 px-3 py-2"></div>
            </div>
            @foreach (['first_name', 'last_name', 'email'] as $field)
                @error($field)<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            @endforeach
            <div class="mt-5 flex gap-3">
                <button type="button" wire:click="save" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Save</button>
                <button type="button" wire:click="$set('showForm', false)" class="rounded-lg border border-slate-300 px-4 py-2 text-sm">Cancel</button>
            </div>
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 p-4"><input type="search" wire:model.live.debounce.300ms="search" placeholder="Search teachers..." class="w-full max-w-md rounded-lg border border-slate-300 px-3 py-2"></div>
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Employee ID</th><th class="px-4 py-3">Name</th><th class="px-4 py-3">Qualification</th><th class="px-4 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($teachers as $teacher)
                    <tr><td class="px-4 py-3 font-medium">{{ $teacher->employee_number }}</td><td class="px-4 py-3">{{ $teacher->first_name }} {{ $teacher->last_name }}</td><td class="px-4 py-3">{{ $teacher->qualification ?: '—' }}</td><td class="px-4 py-3 text-right">@can('teachers.manage')<button type="button" wire:click="archive({{ $teacher->id }})" wire:confirm="Archive this teacher?" class="text-red-600">Archive</button>@endcan</td></tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">No teachers found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-slate-100 p-4">{{ $teachers->links() }}</div>
    </div>
</div>
