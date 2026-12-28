<?php

namespace App\Livewire\Operations;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Examination;
use App\Models\ExaminationSubject;
use App\Models\FeeCategory;
use App\Models\Mark;
use App\Models\Notice;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentFee;
use App\Services\AttendanceService;
use App\Services\GradeService;
use App\Services\PaymentService;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class OperationsManager extends Component
{
    public string $tab = 'attendance';

    public ?int $attendance_student_id = null;
    public ?int $attendance_year_id = null;
    public ?int $attendance_class_id = null;
    public ?int $attendance_section_id = null;
    public string $attendance_date = '';
    public string $attendance_status = 'present';

    public ?int $exam_year_id = null;
    public string $exam_name = '';
    public string $exam_starts_at = '';
    public string $exam_ends_at = '';

    public ?int $mark_exam_subject_id = null;
    public ?int $mark_student_id = null;
    public string $obtained_marks = '';

    public string $fee_category_name = '';
    public ?int $payment_student_fee_id = null;
    public string $payment_amount = '';
    public string $payment_method = 'cash';

    public string $notice_title = '';
    public string $notice_body = '';

    public function recordAttendance(AttendanceService $service): void
    {
        abort_unless(auth()->user()->can('attendance.manage'), 403);

        $this->validate([
            'attendance_student_id' => ['required', 'exists:students,id'],
            'attendance_year_id' => ['required', 'exists:academic_years,id'],
            'attendance_class_id' => ['required', 'exists:classes,id'],
            'attendance_section_id' => ['required', 'exists:sections,id'],
            'attendance_date' => ['required', 'date'],
            'attendance_status' => ['required', 'in:present,absent,late,excused'],
        ]);

        $service->record(
            Student::findOrFail($this->attendance_student_id),
            $this->attendance_year_id,
            $this->attendance_class_id,
            $this->attendance_section_id,
            $this->attendance_date,
            $this->attendance_status,
            null,
            auth()->id(),
        );

        session()->flash('success', 'Attendance recorded.');
    }

    public function createExamination(): void
    {
        abort_unless(auth()->user()->can('exams.manage'), 403);

        $this->validate([
            'exam_year_id' => ['required', 'exists:academic_years,id'],
            'exam_name' => ['required', 'string', 'max:255'],
            'exam_starts_at' => ['required', 'date'],
            'exam_ends_at' => ['required', 'date', 'after_or_equal:exam_starts_at'],
        ]);

        Examination::create([
            'academic_year_id' => $this->exam_year_id,
            'name' => $this->exam_name,
            'starts_at' => $this->exam_starts_at,
            'ends_at' => $this->exam_ends_at,
            'is_published' => false,
        ]);

        session()->flash('success', 'Examination created.');
    }

    public function recordMark(GradeService $grades): void
    {
        abort_unless(auth()->user()->can('results.manage'), 403);

        $this->validate([
            'mark_exam_subject_id' => ['required', 'exists:examination_subjects,id'],
            'mark_student_id' => ['required', 'exists:students,id'],
            'obtained_marks' => ['required', 'numeric', 'min:0'],
        ]);

        $subject = ExaminationSubject::findOrFail($this->mark_exam_subject_id);
        if ((float) $this->obtained_marks > (float) $subject->total_marks) {
            $this->addError('obtained_marks', 'Obtained marks cannot exceed total marks.');
            return;
        }

        $mark = Mark::create([
            'examination_id' => $subject->examination_id,
            'examination_subject_id' => $subject->id,
            'student_id' => $this->mark_student_id,
            'obtained_marks' => $this->obtained_marks,
        ]);
        $grades->applyToMark($mark, 'Default');

        session()->flash('success', 'Mark recorded.');
    }

    public function createFeeCategory(): void
    {
        abort_unless(auth()->user()->can('fees.manage'), 403);

        $this->validate([
            'fee_category_name' => ['required', 'string', 'max:100', 'unique:fee_categories,name'],
        ]);

        FeeCategory::create(['name' => $this->fee_category_name]);
        $this->reset('fee_category_name');
        session()->flash('success', 'Fee category created.');
    }

    public function recordPayment(PaymentService $payments): void
    {
        abort_unless(auth()->user()->can('fees.manage'), 403);

        $this->validate([
            'payment_student_fee_id' => ['required', 'exists:student_fees,id'],
            'payment_amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'string', 'max:30'],
        ]);

        $payments->recordPayment(
            StudentFee::findOrFail($this->payment_student_fee_id),
            auth()->id(),
            $this->payment_amount,
            $this->payment_method,
        );

        session()->flash('success', 'Payment recorded.');
    }

    public function createNotice(): void
    {
        abort_unless(auth()->user()->can('users.manage') || auth()->user()->can('settings.manage'), 403);

        $this->validate([
            'notice_title' => ['required', 'string', 'max:255'],
            'notice_body' => ['required', 'string'],
        ]);

        Notice::create([
            'created_by' => auth()->id(),
            'title' => $this->notice_title,
            'body' => $this->notice_body,
            'published_at' => now(),
        ]);

        $this->reset(['notice_title', 'notice_body']);
        session()->flash('success', 'Notice published.');
    }

    public function render(): View
    {
        return view('livewire.operations.manager', [
            'years' => AcademicYear::query()->orderByDesc('start_date')->get(),
            'classes' => SchoolClass::query()->orderBy('name')->get(),
            'sections' => Section::query()->orderBy('name')->get(),
            'students' => Student::query()->whereNull('deleted_at')->orderBy('last_name')->get(),
            'exams' => Examination::query()->orderByDesc('starts_at')->get(),
            'examSubjects' => ExaminationSubject::query()->with('subject')->get(),
            'feeCategories' => FeeCategory::query()->orderBy('name')->get(),
            'studentFees' => StudentFee::query()->with('student')->orderBy('id')->get(),
            'notices' => Notice::query()->latest()->limit(10)->get(),
        ]);
    }
}
