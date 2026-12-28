@php($title = 'Dashboard')

<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-950">Dashboard</h1>
        <p class="mt-1 text-sm text-slate-500">Your role and authorized modules will determine the data shown here.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Students</p>
            <p class="mt-2 text-2xl font-bold text-slate-950">--</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Teachers</p>
            <p class="mt-2 text-2xl font-bold text-slate-950">--</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Classes</p>
            <p class="mt-2 text-2xl font-bold text-slate-950">--</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Attendance Today</p>
            <p class="mt-2 text-2xl font-bold text-slate-950">--</p>
        </div>
    </div>
</div>
