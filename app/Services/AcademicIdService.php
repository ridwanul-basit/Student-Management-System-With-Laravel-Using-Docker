<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Support\Carbon;

class AcademicIdService
{
    public function nextStudentNumber(): string
    {
        $year = Carbon::now()->format('Y');
        $number = (Student::withTrashed()->max('id') ?? 0) + 1;

        return sprintf('SMS-%s-%05d', $year, $number);
    }

    public function nextEmployeeNumber(): string
    {
        $year = Carbon::now()->format('Y');
        $number = (Teacher::withTrashed()->max('id') ?? 0) + 1;

        return sprintf('EMP-%s-%04d', $year, $number);
    }
}
