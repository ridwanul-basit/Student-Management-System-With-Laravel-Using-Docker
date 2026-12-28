<?php

namespace App\Services;

use App\Models\AcademicYear;
use Illuminate\Support\Facades\DB;

class AcademicYearService
{
    public function activate(AcademicYear $year): AcademicYear
    {
        return DB::transaction(function () use ($year) {
            AcademicYear::query()->where('is_active', true)->update(['is_active' => false]);
            $year->update(['is_active' => true]);

            return $year->refresh();
        });
    }
}
