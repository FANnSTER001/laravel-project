<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\student\StudentController;
use App\Http\Controllers\GroupController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students/create', function () {
    return view('student.create');
});

Route::get('/groups/create', function () {
    return view('group.create');
});

Route::post('/students', [StudentController::class, 'store'])->name('students.post');

Route::post('/groups', [GroupController::class, 'store'])->name('groups.store');