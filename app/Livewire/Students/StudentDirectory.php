<?php

namespace App\Livewire\Students;

use App\Enums\StudentStatus;
use App\Models\Student;
use App\Services\AcademicIdService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class StudentDirectory extends Component
{
    use AuthorizesRequests, WithFileUploads, WithPagination;

    public string $search = '';

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $phone = '';

    public string $admission_date = '';

    public string $status = 'active';

    public $profile_image;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->authorize('create', Student::class);
        $this->resetForm();
        $this->admission_date = now()->toDateString();
        $this->showForm = true;
    }

    public function edit(int $studentId): void
    {
        $student = Student::findOrFail($studentId);
        $this->authorize('update', $student);

        $this->editingId = $student->id;
        $this->first_name = $student->first_name;
        $this->last_name = $student->last_name;
        $this->email = $student->email ?? '';
        $this->phone = $student->phone ?? '';
        $this->admission_date = $student->admission_date->toDateString();
        $this->status = $student->status;
        $this->showForm = true;
    }

    public function save(AcademicIdService $ids): void
    {
        $rules = [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'admission_date' => ['required', 'date'],
            'status' => ['required', 'in:active,archived,graduated,transferred'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        $this->validate($rules);

        $student = $this->editingId
            ? Student::findOrFail($this->editingId)
            : new Student();

        $this->authorize($student->exists ? 'update' : 'create', $student->exists ? $student : Student::class);

        $data = [
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email ?: null,
            'phone' => $this->phone ?: null,
            'admission_date' => $this->admission_date,
            'status' => $this->status,
        ];

        if (! $student->exists) {
            $data['student_number'] = $ids->nextStudentNumber();
        }

        if ($this->profile_image) {
            $data['profile_image'] = $this->profile_image->store('student-profiles', 'local');
        }

        $student->fill($data)->save();

        $this->showForm = false;
        $this->resetForm();
        session()->flash('success', $student->wasRecentlyCreated ? 'Student created.' : 'Student updated.');
    }

    public function archive(int $studentId): void
    {
        $student = Student::findOrFail($studentId);
        $this->authorize('delete', $student);
        $student->update(['status' => StudentStatus::Archived->value]);
        $student->delete();
        session()->flash('success', 'Student archived.');
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->first_name = '';
        $this->last_name = '';
        $this->email = '';
        $this->phone = '';
        $this->admission_date = '';
        $this->status = 'active';
        $this->profile_image = null;
    }

    public function render(): View
    {
        $this->authorize('viewAny', Student::class);

        return view('livewire.students.directory', [
            'students' => Student::query()
                ->where(function ($query) {
                    $search = trim($this->search);
                    $query->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('student_number', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                ->whereNull('deleted_at')
                ->orderBy('last_name')
                ->paginate(15),
        ]);
    }
}
