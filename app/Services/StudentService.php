<?php

namespace App\Services;

use App\Models\College\Student;
use Illuminate\Pagination\LengthAwarePaginator;

final readonly class StudentService
{
    public function createStudent(array $data): Student
    {
        return Student::create($data);
    }

    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return Student::paginate($perPage);
    }

    public function getById(int $id): Student
    {
        return Student::findOrFail($id);
    }

    public function update(Student $student, array $data): bool
    {
        return $student->update($data);
    }

    public function delete(Student $student): bool
    {
        return $student->delete();
    }
}