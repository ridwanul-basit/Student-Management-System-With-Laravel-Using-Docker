<?php

namespace App\Livewire\Guardians;

use App\Models\Guardian;
use App\Models\Student;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class GuardianDirectory extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showForm = false;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public ?int $student_id = null;

    public string $relationship = 'Parent';

    public function create(): void
    {
        abort_unless(auth()->user()->can('users.manage'), 403);
        $this->reset(['name', 'email', 'phone', 'student_id', 'relationship']);
        $this->showForm = true;
    }

    public function save(): void
    {
        abort_unless(auth()->user()->can('users.manage'), 403);

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:guardians,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'student_id' => ['nullable', 'exists:students,id'],
            'relationship' => ['required', 'string', 'max:50'],
        ]);

        $guardian = Guardian::create([
            'name' => $this->name,
            'email' => $this->email ?: null,
            'phone' => $this->phone ?: null,
        ]);

        if ($this->student_id) {
            $guardian->students()->syncWithoutDetaching([
                $this->student_id => [
                    'relationship' => $this->relationship,
                    'is_primary' => true,
                ],
            ]);
        }

        $this->showForm = false;
        $this->reset(['name', 'email', 'phone', 'student_id', 'relationship']);
        session()->flash('success', 'Guardian created.');
    }

    public function render(): View
    {
        abort_unless(auth()->user()->can('users.manage') || auth()->user()->can('students.view'), 403);

        return view('livewire.guardians.directory', [
            'guardians' => Guardian::query()
                ->withCount('students')
                ->where('name', 'like', "%{$this->search}%")
                ->orderBy('name')
                ->paginate(15),
            'students' => Student::query()->whereNull('deleted_at')->orderBy('last_name')->get(),
        ]);
    }
}
