<?php

namespace App\Services;

use App\Models\GradingScale;
use App\Models\Mark;

class GradeService
{
    public function calculate(string $obtainedMarks, string $totalMarks, string $scaleName): array
    {
        $percentage = (float) $totalMarks > 0
            ? ((float) $obtainedMarks / (float) $totalMarks) * 100
            : 0;

        $scale = GradingScale::query()
            ->where('name', $scaleName)
            ->where('minimum_percentage', '<=', $percentage)
            ->where('maximum_percentage', '>=', $percentage)
            ->orderByDesc('minimum_percentage')
            ->first();

        return [
            'percentage' => round($percentage, 2),
            'grade' => $scale?->grade,
            'grade_point' => $scale?->grade_point,
        ];
    }

    public function applyToMark(Mark $mark, string $scaleName): Mark
    {
        $total = $mark->subject->total_marks;
        $result = $this->calculate((string) $mark->obtained_marks, (string) $total, $scaleName);

        $mark->update([
            'grade' => $result['grade'],
            'grade_point' => $result['grade_point'],
        ]);

        return $mark->refresh();
    }
}
