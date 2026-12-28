<div>
    <div class="mb-6"><h1 class="text-2xl font-bold text-slate-950">Operations</h1><p class="mt-1 text-sm text-slate-500">Attendance, examinations, finance, and notices</p></div>
    @if (session('success'))<div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>@endif
    <div class="mb-6 flex flex-wrap gap-2">
        @foreach(['attendance','examinations','marks','fees','notices'] as $tabName)
            <button type="button" wire:click="$set('tab','{{ $tabName }}')" class="rounded-lg px-4 py-2 text-sm font-medium {{ $tab === $tabName ? 'bg-blue-600 text-white' : 'border border-slate-200 bg-white text-slate-600' }}">{{ ucfirst($tabName) }}</button>
        @endforeach
    </div>
    <div class="rounded-xl border border-slate-200 bg-white p-6">
        @if ($tab === 'attendance')
            @can('attendance.manage')
                <div class="grid gap-4 md:grid-cols-3">
                    <select wire:model="attendance_student_id" class="rounded-lg border border-slate-300 px-3 py-2"><option value="">Student</option>@foreach($students as $student)<option value="{{ $student->id }}">{{ $student->student_number }} · {{ $student->first_name }} {{ $student->last_name }}</option>@endforeach</select>
                    <select wire:model="attendance_year_id" class="rounded-lg border border-slate-300 px-3 py-2"><option value="">Academic year</option>@foreach($years as $year)<option value="{{ $year->id }}">{{ $year->name }}</option>@endforeach</select>
                    <select wire:model="attendance_class_id" class="rounded-lg border border-slate-300 px-3 py-2"><option value="">Class</option>@foreach($classes as $class)<option value="{{ $class->id }}">{{ $class->name }}</option>@endforeach</select>
                    <select wire:model="attendance_section_id" class="rounded-lg border border-slate-300 px-3 py-2"><option value="">Section</option>@foreach($sections as $section)<option value="{{ $section->id }}">{{ $section->name }}</option>@endforeach</select>
                    <input type="date" wire:model="attendance_date" class="rounded-lg border border-slate-300 px-3 py-2">
                    <select wire:model="attendance_status" class="rounded-lg border border-slate-300 px-3 py-2"><option value="present">Present</option><option value="absent">Absent</option><option value="late">Late</option><option value="excused">Excused</option></select>
                </div>
                <button type="button" wire:click="recordAttendance" class="mt-4 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Record attendance</button>
            @else
                <p class="text-sm text-slate-500">You do not have permission to manage attendance.</p>
            @endcan
        @elseif ($tab === 'examinations')
            @can('exams.manage')
                <div class="grid gap-4 md:grid-cols-2">
                    <select wire:model="exam_year_id" class="rounded-lg border border-slate-300 px-3 py-2"><option value="">Academic year</option>@foreach($years as $year)<option value="{{ $year->id }}">{{ $year->name }}</option>@endforeach</select>
                    <input type="text" wire:model="exam_name" placeholder="Midterm Examination" class="rounded-lg border border-slate-300 px-3 py-2">
                    <input type="date" wire:model="exam_starts_at" class="rounded-lg border border-slate-300 px-3 py-2">
                    <input type="date" wire:model="exam_ends_at" class="rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <button type="button" wire:click="createExamination" class="mt-4 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Create examination</button>
                <div class="mt-5 space-y-2">@foreach($exams as $exam)<div class="flex justify-between rounded-lg border border-slate-100 px-3 py-2 text-sm"><span>{{ $exam->name }}</span><span class="text-slate-500">{{ $exam->is_published ? 'Published' : 'Draft' }}</span></div>@endforeach</div>
            @else
                <p class="text-sm text-slate-500">You do not have permission to manage examinations.</p>
            @endcan
        @elseif ($tab === 'marks')
            @can('results.manage')
                <div class="grid gap-4 md:grid-cols-3">
                    <select wire:model="mark_exam_subject_id" class="rounded-lg border border-slate-300 px-3 py-2"><option value="">Examination subject</option>@foreach($examSubjects as $item)<option value="{{ $item->id }}">{{ $item->subject->name }} · {{ $item->total_marks }} marks</option>@endforeach</select>
                    <select wire:model="mark_student_id" class="rounded-lg border border-slate-300 px-3 py-2"><option value="">Student</option>@foreach($students as $student)<option value="{{ $student->id }}">{{ $student->student_number }} · {{ $student->first_name }} {{ $student->last_name }}</option>@endforeach</select>
                    <input type="number" step="0.01" wire:model="obtained_marks" placeholder="Obtained marks" class="rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <button type="button" wire:click="recordMark" class="mt-4 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Record mark</button>
            @else
                <p class="text-sm text-slate-500">You do not have permission to manage results.</p>
            @endcan
        @elseif ($tab === 'fees')
            @can('fees.manage')
                <div class="grid gap-6 md:grid-cols-2">
                    <div><h2 class="mb-3 font-semibold">Fee categories</h2><div class="flex gap-2"><input type="text" wire:model="fee_category_name" placeholder="Tuition" class="flex-1 rounded-lg border border-slate-300 px-3 py-2"><button type="button" wire:click="createFeeCategory" class="rounded-lg bg-blue-600 px-3 py-2 text-sm text-white">Add</button></div><div class="mt-3 flex flex-wrap gap-2">@foreach($feeCategories as $category)<span class="rounded-full border border-slate-200 px-3 py-1 text-sm">{{ $category->name }}</span>@endforeach</div></div>
                    <div><h2 class="mb-3 font-semibold">Record payment</h2><select wire:model="payment_student_fee_id" class="mb-2 w-full rounded-lg border border-slate-300 px-3 py-2"><option value="">Student fee</option>@foreach($studentFees as $fee)<option value="{{ $fee->id }}">{{ $fee->student->student_number }} · {{ $fee->status }} · {{ $fee->outstandingAmount() }} due</option>@endforeach</select><div class="grid grid-cols-2 gap-2"><input type="number" step="0.01" wire:model="payment_amount" placeholder="Amount" class="rounded-lg border border-slate-300 px-3 py-2"><select wire:model="payment_method" class="rounded-lg border border-slate-300 px-3 py-2"><option value="cash">Cash</option><option value="bank">Bank</option><option value="mobile">Mobile money</option></select></div><button type="button" wire:click="recordPayment" class="mt-3 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Record payment</button></div>
                </div>
            @else
                <p class="text-sm text-slate-500">You do not have permission to manage fees.</p>
            @endcan
        @else
            <div>
                <div class="grid gap-3 md:grid-cols-2"><input type="text" wire:model="notice_title" placeholder="Notice title" class="rounded-lg border border-slate-300 px-3 py-2"><textarea wire:model="notice_body" placeholder="Notice message" class="rounded-lg border border-slate-300 px-3 py-2 md:row-span-2"></textarea></div>
                <button type="button" wire:click="createNotice" class="mt-3 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Publish notice</button>
                <div class="mt-5 space-y-2">@foreach($notices as $notice)<div class="rounded-lg border border-slate-100 p-3"><strong>{{ $notice->title }}</strong><p class="mt-1 text-sm text-slate-500">{{ $notice->body }}</p></div>@endforeach</div>
            </div>
        @endif
    </div>
</div>
