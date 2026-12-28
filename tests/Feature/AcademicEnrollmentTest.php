<?php

namespace Tests\Feature;

use App\Enums\EnrollmentStatus;
use App\Models\AcademicYear;
use App\Models\Enrollment;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Services\EnrollmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AcademicEnrollmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_duplicate_enrollment_is_rejected(): void
    {
        [$student, $year, $class, $section] = $this->academicRecords();
        $service = app(EnrollmentService::class);

        $service->enroll($student, $year->id, $class->id, $section->id);

        $this->expectException(ValidationException::class);
        $service->enroll($student, $year->id, $class->id, $section->id);
    }

    public function test_section_capacity_is_enforced(): void
    {
        [$student, $year, $class, $section] = $this->academicRecords(sectionCapacity: 1);

        app(EnrollmentService::class)->enroll($student, $year->id, $class->id, $section->id);

        $secondStudent = Student::create([
            'student_number' => 'SMS-2026-0002',
            'first_name' => 'Second',
            'last_name' => 'Student',
            'admission_date' => '2026-01-01',
            'status' => 'active',
        ]);

        $this->expectException(ValidationException::class);
        app(EnrollmentService::class)->enroll($secondStudent, $year->id, $class->id, $section->id);
    }

    public function test_promotion_creates_new_record_and_preserves_previous_record(): void
    {
        [$student, $year, $class, $section] = $this->academicRecords();
        $service = app(EnrollmentService::class);

        $oldEnrollment = $service->enroll($student, $year->id, $class->id, $section->id);

        $nextClass = SchoolClass::create([
            'academic_year_id' => $year->id,
            'name' => 'Grade 11',
            'code' => 'G11',
            'is_active' => true,
        ]);
        $nextSection = Section::create([
            'class_id' => $nextClass->id,
            'name' => 'A',
            'capacity' => 30,
        ]);

        $newEnrollment = $service->promote($oldEnrollment, $nextClass->id, $nextSection->id, $year->id);

        $this->assertDatabaseHas('enrollments', [
            'id' => $oldEnrollment->id,
            'status' => EnrollmentStatus::Promoted->value,
        ]);
        $this->assertDatabaseHas('enrollments', [
            'id' => $newEnrollment->id,
            'promoted_from_enrollment_id' => $oldEnrollment->id,
            'status' => EnrollmentStatus::Active->value,
        ]);
        $this->assertSame(2, Enrollment::withTrashed()->where('student_id', $student->id)->count());
    }

    private function academicRecords(int $sectionCapacity = 30): array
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
            'capacity' => $sectionCapacity,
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
