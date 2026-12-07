<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Models\College\Student;
use App\Models\College\Group;
use App\Services\StudentService;
use App\Http\Requests\student\StoreStudentRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class StudentController extends Controller
{
    public function __construct(
        private readonly StudentService $studentService
    ) {}

    public function index(): View
    {
        $students = $this->studentService->getAllPaginated(10);
        return view('student.index', compact('students'));
    }

    public function create(): View
    {
        $groups = Group::all(); 
        return view('student.create', compact('groups'));
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $this->studentService->createStudent($request->validated());
        return redirect()->route('students.index')->with('success', 'Студент создан');
    }

    public function show(Student $student): View
    {
        return view('student.show', compact('student'));
    }

    public function edit(Student $student): View
    {
        $groups = Group::all();
        return view('student.edit', compact('student', 'groups'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $data = $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'middleName' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'required|string|max:20',
            'birthDate' => 'required|date',
            'group_id' => 'required|exists:groups,id',
        ]);

        $data['isActive'] = $request->has('isActive') ? true : false;

        $this->studentService->update($student, $data);

        return redirect()->route('students.index')->with('success', 'Студент обновлен');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $this->studentService->delete($student);
        return redirect()->route('students.index')->with('success', 'Студент удален');
    }
}