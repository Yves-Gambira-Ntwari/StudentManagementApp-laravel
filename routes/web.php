<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {

    $totalStudents = \App\Models\Student::count();

    return view('welcome', compact('totalStudents'));
});

// CREATE: Display registration form
Route::get('/students/create', [StudentController::class, 'create']);

// STORE: Save new student
Route::post('/students/store', [StudentController::class, 'store']);

// READ: Display all students
Route::get('/students', [StudentController::class, 'index']);

// EDIT: Display student editing form
Route::get('/students/{id}/edit', [StudentController::class, 'edit']);

// UPDATE: Save edited student information
Route::put('/students/{id}', [StudentController::class, 'update']);

// DELETE: Remove a student
Route::delete('/students/{id}', [StudentController::class, 'destroy']);
