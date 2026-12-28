<?php

namespace App\Livewire\Teachers;

use App\Models\Teacher;
use App\Services\AcademicIdService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class TeacherDirectory extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';

    public bool $showForm = false;

    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $phone = '';

    public string $qualification = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        abort_unless(auth()->user()->can('teachers.manage'), 403);
        $this->reset(['first_name', 'last_name', 'email', 'phone', 'qualification']);
        $this->showForm = true;
    }

    public function save(AcademicIdService $ids): void
    {
        abort_unless(auth()->user()->can('teachers.manage'), 403);

        $this->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255', 'unique:teachers,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'qualification' => ['nullable', 'string', 'max:255'],
        ]);

        Teacher::create([
            'employee_number' => $ids->nextEmployeeNumber(),
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email ?: null,
            'phone' => $this->phone ?: null,
            'qualification' => $this->qualification ?: null,
            'status' => 'active',
        ]);

        $this->showForm = false;
        $this->reset(['first_name', 'last_name', 'email', 'phone', 'qualification']);
        session()->flash('success', 'Teacher created.');
    }

    public function archive(int $teacherId): void
    {
        abort_unless(auth()->user()->can('teachers.manage'), 403);
        $teacher = Teacher::findOrFail($teacherId);
        $teacher->update(['status' => 'inactive']);
        $teacher->delete();
        session()->flash('success', 'Teacher archived.');
    }

    public function render(): View
    {
        abort_unless(auth()->user()->can('teachers.view'), 403);

        return view('livewire.teachers.directory', [
            'teachers' => Teacher::query()
                ->where(function ($query) {
                    $query->where('first_name', 'like', "%{$this->search}%")
                        ->orWhere('last_name', 'like', "%{$this->search}%")
                        ->orWhere('employee_number', 'like', "%{$this->search}%");
                })
                ->orderBy('last_name')
                ->paginate(15),
        ]);
    }
}
