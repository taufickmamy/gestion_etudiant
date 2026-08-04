<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Student::query();
        $search = trim((string) $request->query('search'));
        $status = (string) $request->query('status');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('enrollment_number', 'like', "%{$search}%");
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $students = $query->latest()->paginate(10)->withQueryString();

        return view('students.index', compact('students', 'search', 'status'));
    }

    public function create(): View
    {
        return view('students.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);

        Student::create($data);

        return redirect()->route('students.index')->with('success', 'Étudiant ajouté avec succès.');
    }

    public function edit(Student $student): View
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $data = $this->validateData($request, $student->id);

        $student->update($data);

        return redirect()->route('students.index')->with('success', 'Étudiant modifié avec succès.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Étudiant supprimé avec succès.');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email,' . $ignoreId],
            'phone' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:M,F,Other'],
            'address' => ['nullable', 'string'],
            'enrollment_number' => ['required', 'string', 'max:50', 'unique:students,enrollment_number,' . $ignoreId],
            'field_of_study' => ['nullable', 'string', 'max:100'],
            'enrollment_date' => ['nullable', 'date'],
            'status' => ['required', 'in:' . implode(',', Student::STATUSES)],
        ]);
    }
}
