<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Examination;
use App\Models\ExaminationSubject;
use App\Models\FeeCategory;
use App\Models\FeeStructure;
use App\Models\GradingScale;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\User;
use App\Services\AttendanceService;
use App\Services\GradeService;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class OperationalModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_duplicate_attendance_is_rejected(): void
    {
        [$student, $year, $class, $section] = $this->attendanceRecords();
        $service = app(AttendanceService::class);

        $service->record(
            $student,
            $year->id,
            $class->id,
            $section->id,
            '2026-09-01',
            'present',
            null,
            null,
        );

        $this->expectException(ValidationException::class);
        $service->record(
            $student,
            $year->id,
            $class->id,
            $section->id,
            '2026-09-01',
            'late',
            null,
            null,
        );
    }

    public function test_configurable_grade_scale_is_applied(): void
    {
        GradingScale::create([
            'name' => 'Default',
            'minimum_percentage' => 80,
            'maximum_percentage' => 100,
            'grade' => 'A',
            'grade_point' => 4,
        ]);

        $year = AcademicYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-08-01',
            'end_date' => '2027-06-30',
            'is_active' => true,
        ]);
        $student = Student::create([
            'student_number' => 'SMS-2026-0001',
            'first_name' => 'Test',
            'last_name' => 'Student',
            'admission_date' => '2026-08-01',
            'status' => 'active',
        ]);
        $examination = Examination::create([
            'academic_year_id' => $year->id,
            'name' => 'Midterm',
            'starts_at' => '2026-10-01',
            'ends_at' => '2026-10-05',
            'is_published' => false,
        ]);
        $subject = ExaminationSubject::create([
            'examination_id' => $examination->id,
            'subject_id' => \App\Models\Subject::create([
                'name' => 'Mathematics',
                'code' => 'MATH',
                'is_active' => true,
            ])->id,
            'total_marks' => 100,
            'passing_marks' => 40,
        ]);
        $mark = Mark::create([
            'examination_id' => $examination->id,
            'examination_subject_id' => $subject->id,
            'student_id' => $student->id,
            'obtained_marks' => 85,
        ]);

        app(GradeService::class)->applyToMark($mark, 'Default');

        $this->assertDatabaseHas('marks', [
            'id' => $mark->id,
            'grade' => 'A',
            'grade_point' => 4,
        ]);
    }

    public function test_payment_cannot_exceed_outstanding_balance(): void
    {
        $user = User::factory()->create();
        $student = Student::create([
            'student_number' => 'SMS-2026-0001',
            'first_name' => 'Test',
            'last_name' => 'Student',
            'admission_date' => '2026-08-01',
            'status' => 'active',
        ]);
        $year = AcademicYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-08-01',
            'end_date' => '2027-06-30',
            'is_active' => true,
        ]);
        $class = SchoolClass::create([
            'academic_year_id' => $year->id,
            'name' => 'Grade 10',
            'code' => 'G10',
            'is_active' => true,
        ]);
        $category = FeeCategory::create(['name' => 'Tuition']);
        $structure = FeeStructure::create([
            'academic_year_id' => $year->id,
            'class_id' => $class->id,
            'fee_category_id' => $category->id,
            'amount' => 1000,
        ]);
        $studentFee = StudentFee::create([
            'student_id' => $student->id,
            'fee_structure_id' => $structure->id,
            'assigned_amount' => 1000,
            'discount_amount' => 100,
            'paid_amount' => 0,
            'status' => 'pending',
        ]);

        $this->expectException(ValidationException::class);
        app(PaymentService::class)->recordPayment(
            $studentFee,
            $user->id,
            '1000.00',
            'cash',
        );
    }

    private function attendanceRecords(): array
    {
        $year = AcademicYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-08-01',
            'end_date' => '2027-06-30',
            'is_active' => true,
        ]);
        $class = SchoolClass::create([
            'academic_year_id' => $year->id,
            'name' => 'Grade 10',
            'code' => 'G10',
            'is_active' => true,
        ]);
        $section = Section::create([
            'class_id' => $class->id,
            'name' => 'A',
            'capacity' => 30,
        ]);
        $student = Student::create([
            'student_number' => 'SMS-2026-0001',
            'first_name' => 'Test',
            'last_name' => 'Student',
            'admission_date' => '2026-08-01',
            'status' => 'active',
        ]);

        return [$student, $year, $class, $section];
    }
}
