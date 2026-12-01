<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;
use App\Services\StudentService;
use App\Http\Requests\student\StoreStudentRequest;

class StudentController extends Controller
{
    public function __construct(
        private StudentService $studentService
    )
    {

    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request)
    {
        $data = $request->validated();
        $student = $this->StudentService->createStudent($data);
        dd($student);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
