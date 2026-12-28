<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? config('app.name') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @livewireStyles
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-900">
        @auth
            <div class="min-h-screen lg:grid lg:grid-cols-[240px_1fr]">
                <aside class="hidden border-r border-slate-200 bg-white lg:flex lg:flex-col">
                    <div class="flex h-16 items-center border-b border-slate-200 px-6">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600 font-bold text-white">S</div>
                        <span class="ml-3 font-semibold text-slate-900">SMS</span>
                    </div>
                    <nav class="flex-1 space-y-1 p-4 text-sm" aria-label="Primary navigation">
                        <a href="/dashboard" class="block rounded-lg bg-blue-50 px-3 py-2 font-medium text-blue-700">Dashboard</a>
                        @can('students.view')
                            <a href="{{ route('students.index') }}" class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100">Students</a>
                        @endcan
                        @can('teachers.view')
                            <a href="{{ route('teachers.index') }}" class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100">Teachers</a>
                        @endcan
                        @can('attendance.view')
                            <a href="{{ route('operations.index') }}" class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100">Attendance</a>
                        @endcan
                        @can('reports.view')
                            <a href="{{ route('reports.index') }}" class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100">Reports</a>
                        @endcan
                        @can('users.manage')
                            <a href="{{ route('guardians.index') }}" class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100">Guardians</a>
                        @endcan
                        @can('settings.manage')
                            <a href="{{ route('academics.index') }}" class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100">Academic Setup</a>
                        @endcan
                        @can('audit-logs.view')
                            <a href="{{ route('audit-logs.index') }}" class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100">Audit Logs</a>
                        @endcan
                    </nav>
                    <div class="border-t border-slate-200 p-4">
                        <p class="mb-2 truncate px-3 text-xs text-slate-500">{{ auth()->user()->email }}</p>
                        <livewire:auth.logout-button />
                    </div>
                </aside>
                <main class="min-w-0">
                    <header class="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-6">
                        <p class="text-sm text-slate-500">Student Management System</p>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                            {{ auth()->user()->getRoleNames()->first() ?? 'No role' }}
                        </span>
                    </header>
                    <div class="p-6">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        @else
            {{ $slot }}
        @endauth

        @livewireScripts
    </body>
</html>
