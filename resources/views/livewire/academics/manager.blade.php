<div>
    <div class="mb-6"><h1 class="text-2xl font-bold text-slate-950">Academic Setup</h1><p class="mt-1 text-sm text-slate-500">Academic years, classes, sections, and subjects</p></div>
    @if (session('success'))<div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>@endif
    <div class="grid gap-6 xl:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="mb-4 font-semibold">Academic years</h2>
            <div class="grid gap-3 sm:grid-cols-2">
                <input type="text" wire:model="year_name" placeholder="2026–2027" class="rounded-lg border border-slate-300 px-3 py-2">
                <div class="grid grid-cols-2 gap-2"><input type="date" wire:model="start_date" class="rounded-lg border border-slate-300 px-2 py-2"><input type="date" wire:model="end_date" class="rounded-lg border border-slate-300 px-2 py-2"></div>
            </div>
            <button type="button" wire:click="createYear" class="mt-3 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Create year</button>
            <div class="mt-4 space-y-2">@foreach($years as $year)<div class="flex items-center justify-between rounded-lg border border-slate-100 px-3 py-2 text-sm"><span>{{ $year->name }}</span>@if($year->is_active)<span class="text-xs font-semibold text-emerald-600">Active</span>@else<button type="button" wire:click="activateYear({{ $year->id }})" class="text-blue-600">Activate</button>@endif</div>@endforeach</div>
        </section>
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="mb-4 font-semibold">Classes and sections</h2>
            <select wire:model="selected_year_id" class="mb-3 w-full rounded-lg border border-slate-300 px-3 py-2"><option value="">Select academic year</option>@foreach($years as $year)<option value="{{ $year->id }}">{{ $year->name }}</option>@endforeach</select>
            <div class="grid grid-cols-2 gap-2"><input type="text" wire:model="class_name" placeholder="Grade 10" class="rounded-lg border border-slate-300 px-3 py-2"><input type="text" wire:model="class_code" placeholder="G10" class="rounded-lg border border-slate-300 px-3 py-2"></div>
            <button type="button" wire:click="createClass" class="mt-3 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Create class</button>
            <div class="mt-4 grid gap-2">
                @foreach($classes as $class)
                    <div class="rounded-lg border border-slate-100 p-3 text-sm"><div class="flex justify-between"><strong>{{ $class->name }}</strong><span class="text-slate-500">{{ $class->academicYear->name }}</span></div><div class="mt-2 flex flex-wrap gap-2">@foreach($class->sections as $section)<span class="rounded-full bg-slate-100 px-2 py-1">{{ $section->name }}</span>@endforeach</div></div>
                @endforeach
            </div>
            <div class="mt-4 flex gap-2"><select wire:model="selected_class_id" class="flex-1 rounded-lg border border-slate-300 px-3 py-2"><option value="">Select class</option>@foreach($classes as $class)<option value="{{ $class->id }}">{{ $class->name }}</option>@endforeach</select><input type="text" wire:model="section_name" placeholder="Section A" class="rounded-lg border border-slate-300 px-3 py-2"><button type="button" wire:click="createSection" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">Add</button></div>
        </section>
        <section class="rounded-xl border border-slate-200 bg-white p-5 xl:col-span-2">
            <h2 class="mb-4 font-semibold">Subjects</h2>
            <div class="flex gap-2"><input type="text" wire:model="subject_name" placeholder="Mathematics" class="flex-1 rounded-lg border border-slate-300 px-3 py-2"><input type="text" wire:model="subject_code" placeholder="MATH" class="w-40 rounded-lg border border-slate-300 px-3 py-2"><button type="button" wire:click="createSubject" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Create</button></div>
            <div class="mt-4 flex flex-wrap gap-2">@foreach($subjects as $subject)<span class="rounded-full border border-slate-200 px-3 py-1 text-sm">{{ $subject->name }} ({{ $subject->code }})</span>@endforeach</div>
        </section>
    </div>
</div>
