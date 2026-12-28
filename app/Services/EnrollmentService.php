<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Models\Enrollment;
use App\Models\Section;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EnrollmentService
{
    public function enroll(
        Student $student,
        int $academicYearId,
        int $classId,
        int $sectionId,
    ): Enrollment {
        return DB::transaction(function () use ($student, $academicYearId, $classId, $sectionId) {
            $section = Section::query()
                ->lockForUpdate()
                ->whereKey($sectionId)
                ->where('class_id', $classId)
                ->firstOrFail();

            $activeCount = Enrollment::query()
                ->where('section_id', $sectionId)
                ->where('academic_year_id', $academicYearId)
                ->where('status', EnrollmentStatus::Active->value)
                ->count();

            if ($section->capacity !== null && $activeCount >= $section->capacity) {
                throw ValidationException::withMessages([
                    'section_id' => 'The selected section has reached its capacity.',
                ]);
            }

            $exists = Enrollment::query()
                ->where('student_id', $student->id)
                ->where('academic_year_id', $academicYearId)
                ->where('class_id', $classId)
                ->where('section_id', $sectionId)
                ->whereNull('deleted_at')
                ->exists();

            if ($exists) {
                throw ValidationException::withMessages([
                    'student_id' => 'The student is already enrolled in this academic year and section.',
                ]);
            }

            return Enrollment::create([
                'student_id' => $student->id,
                'academic_year_id' => $academicYearId,
                'class_id' => $classId,
                'section_id' => $sectionId,
                'status' => EnrollmentStatus::Active->value,
                'enrolled_at' => now()->toDateString(),
            ]);
        });
    }

    public function promote(Enrollment $current, int $newClassId, int $newSectionId, int $newAcademicYearId): Enrollment
    {
        return DB::transaction(function () use ($current, $newClassId, $newSectionId, $newAcademicYearId) {
            $locked = Enrollment::query()->lockForUpdate()->findOrFail($current->id);
            $locked->update(['status' => EnrollmentStatus::Promoted->value]);

            $next = $this->enroll(
                $locked->student,
                $newAcademicYearId,
                $newClassId,
                $newSectionId,
            );

            $next->update(['promoted_from_enrollment_id' => $locked->id]);

            return $next;
        });
    }
}
