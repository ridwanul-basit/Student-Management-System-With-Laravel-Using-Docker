<?php

namespace App\Livewire\Reports;

use App\Models\Payment;
use App\Models\Student;
use App\Models\StudentFee;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Layout('layouts.app')]
class ReportsDashboard extends Component
{
    public function exportStudents(): StreamedResponse
    {
        abort_unless(auth()->user()->can('reports.view'), 403);

        $response = Response::streamDownload(function () {
            $handle = fopen('php://output', 'wb');
            fputcsv($handle, ['Student Number', 'First Name', 'Last Name', 'Status']);

            Student::query()->whereNull('deleted_at')->chunk(500, function ($students) use ($handle) {
                foreach ($students as $student) {
                    fputcsv($handle, [
                        $student->student_number,
                        $student->first_name,
                        $student->last_name,
                        $student->status,
                    ]);
                }
            });

            fclose($handle);
        }, 'students.csv', ['Content-Type' => 'text/csv']);

        return $response;
    }

    public function render(): View
    {
        abort_unless(auth()->user()->can('reports.view'), 403);

        return view('livewire.reports.dashboard', [
            'studentCount' => Student::query()->count(),
            'outstandingCount' => StudentFee::query()
                ->whereIn('status', ['pending', 'partial'])
                ->count(),
            'collectionTotal' => Payment::query()->sum('amount'),
        ]);
    }
}
