<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-950">Students</h1>
            <p class="mt-1 text-sm text-slate-500">Student registration and profile management</p>
        </div>
        @can('students.create')
            <button type="button" wire:click="create" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                Add student
            </button>
        @endcan
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
    @endif

    @if ($showForm)
        <div class="mb-6 rounded-xl border border-slate-200 bg-white p-6">
            <h2 class="mb-4 text-lg font-semibold">{{ $editingId ? 'Edit student' : 'New student' }}</h2>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">First name</label>
                    <input type="text" wire:model="first_name" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    @error('first_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Last name</label>
                    <input type="text" wire:model="last_name" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    @error('last_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Email</label>
                    <input type="email" wire:model="email" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Phone</label>
                    <input type="text" wire:model="phone" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Admission date</label>
                    <input type="date" wire:model="admission_date" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Status</label>
                    <select wire:model="status" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                        <option value="active">Active</option>
                        <option value="archived">Archived</option>
                        <option value="graduated">Graduated</option>
                        <option value="transferred">Transferred</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="mb-1 block text-sm font-medium">Profile image</label>
                    <input type="file" wire:model="profile_image" accept=".jpg,.jpeg,.png,.webp" class="block text-sm">
                    @error('profile_image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="mt-5 flex gap-3">
                <button type="button" wire:click="save" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Save</button>
                <button type="button" wire:click="$set('showForm', false)" class="rounded-lg border border-slate-300 px-4 py-2 text-sm">Cancel</button>
            </div>
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 p-4">
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search students..."
                class="w-full max-w-md rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Student ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Admission</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($students as $student)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $student->student_number }}</td>
                            <td class="px-4 py-3">{{ $student->first_name }} {{ $student->last_name }}</td>
                            <td class="px-4 py-3"><span class="rounded-full bg-slate-100 px-2 py-1 text-xs">{{ $student->status }}</span></td>
                            <td class="px-4 py-3">{{ $student->admission_date->format('Y-m-d') }}</td>
                            <td class="px-4 py-3 text-right">
                                @can('students.update')
                                    <button type="button" wire:click="edit({{ $student->id }})" class="mr-3 text-blue-600">Edit</button>
                                @endcan
                                @can('students.delete')
                                    <button type="button" wire:click="archive({{ $student->id }})" wire:confirm="Archive this student?" class="text-red-600">Archive</button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No students found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 p-4">{{ $students->links() }}</div>
    </div>
</div>
