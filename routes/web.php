<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\student\StudentController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students/create', function () {
    return view('student.create');
});
Route::post('/students', [StudentController::class, 'store'])->name('students.post');

Route::get('/groups/create', function () {
    return view('group.create');
});
Route::post('/groups', [GroupController::class, 'store'])->name('groups.store');


Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');