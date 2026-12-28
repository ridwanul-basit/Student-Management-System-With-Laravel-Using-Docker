<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    public function record(
        Student $student,
        int $academicYearId,
        int $classId,
        int $sectionId,
        string $date,
        string $status,
        ?string $remarks,
        ?int $recordedBy,
    ): Attendance {
        return DB::transaction(function () use ($student, $academicYearId, $classId, $sectionId, $date, $status, $remarks, $recordedBy) {
            $exists = Attendance::query()
                ->where('student_id', $student->id)
                ->where('academic_year_id', $academicYearId)
                ->where('class_id', $classId)
                ->where('section_id', $sectionId)
                ->whereDate('attendance_date', $date)
                ->exists();

            if ($exists) {
                throw ValidationException::withMessages([
                    'attendance_date' => 'Attendance already exists for this student and date.',
                ]);
            }

            return Attendance::create([
                'student_id' => $student->id,
                'academic_year_id' => $academicYearId,
                'class_id' => $classId,
                'section_id' => $sectionId,
                'recorded_by' => $recordedBy,
                'attendance_date' => $date,
                'status' => $status,
                'remarks' => $remarks,
            ]);
        });
    }
}
