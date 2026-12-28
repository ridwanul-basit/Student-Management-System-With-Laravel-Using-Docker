<?php

namespace App\Livewire\Academics;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Services\AcademicYearService;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class AcademicManager extends Component
{
    public string $year_name = '';

    public string $start_date = '';

    public string $end_date = '';

    public string $class_name = '';

    public string $class_code = '';

    public ?int $selected_year_id = null;

    public ?int $selected_class_id = null;

    public string $section_name = '';

    public string $subject_name = '';

    public string $subject_code = '';

    public function createYear(): void
    {
        abort_unless(auth()->user()->can('settings.manage'), 403);

        $this->validate([
            'year_name' => ['required', 'string', 'max:100', 'unique:academic_years,name'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
        ]);

        AcademicYear::create([
            'name' => $this->year_name,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_active' => false,
        ]);

        $this->reset(['year_name', 'start_date', 'end_date']);
        session()->flash('success', 'Academic year created.');
    }

    public function activateYear(int $yearId, AcademicYearService $service): void
    {
        abort_unless(auth()->user()->can('settings.manage'), 403);
        $service->activate(AcademicYear::findOrFail($yearId));
        session()->flash('success', 'Academic year activated.');
    }

    public function createClass(): void
    {
        abort_unless(auth()->user()->can('settings.manage'), 403);

        $this->validate([
            'selected_year_id' => ['required', 'exists:academic_years,id'],
            'class_name' => ['required', 'string', 'max:100'],
            'class_code' => ['required', 'string', 'max:30'],
        ]);

        SchoolClass::create([
            'academic_year_id' => $this->selected_year_id,
            'name' => $this->class_name,
            'code' => $this->class_code,
            'is_active' => true,
        ]);

        $this->reset(['class_name', 'class_code']);
        session()->flash('success', 'Class created.');
    }

    public function createSection(): void
    {
        abort_unless(auth()->user()->can('settings.manage'), 403);

        $this->validate([
            'selected_class_id' => ['required', 'exists:classes,id'],
            'section_name' => ['required', 'string', 'max:50'],
        ]);

        Section::create([
            'class_id' => $this->selected_class_id,
            'name' => $this->section_name,
        ]);

        $this->reset(['section_name']);
        session()->flash('success', 'Section created.');
    }

    public function createSubject(): void
    {
        abort_unless(auth()->user()->can('settings.manage'), 403);

        $this->validate([
            'subject_name' => ['required', 'string', 'max:100'],
            'subject_code' => ['required', 'string', 'max:30', 'unique:subjects,code'],
        ]);

        Subject::create([
            'name' => $this->subject_name,
            'code' => $this->subject_code,
            'is_active' => true,
        ]);

        $this->reset(['subject_name', 'subject_code']);
        session()->flash('success', 'Subject created.');
    }

    public function render(): View
    {
        abort_unless(auth()->user()->can('settings.manage'), 403);

        return view('livewire.academics.manager', [
            'years' => AcademicYear::query()->orderByDesc('start_date')->get(),
            'classes' => SchoolClass::query()->with(['academicYear', 'sections'])->orderBy('name')->get(),
            'subjects' => Subject::query()->orderBy('name')->get(),
        ]);
    }
}
