<?php

use App\Http\Controllers\TodoController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Dashboard;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/todos');

Route::get('/admin', [Dashboard::class, 'index'])->name('dashboard');
Route::get('admin/students', [StudentController::class, 'index'])->name('admin.students');

Route::get('/todos', [TodoController::class, 'index'])->name('todos.index');
Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');
Route::get('/todos/{todo}/edit', [TodoController::class, 'edit'])->name('todos.edit');
Route::put('/todos/{todo}', [TodoController::class, 'update'])->name('todos.update');
Route::delete('/todos/{todo}', [TodoController::class, 'destroy'])->name('todos.destroy');

// Students
// Show list of students
Route::get('students/', [StudentController::class, 'index'])->name('students.index');
// Create form
Route::get('students/create', [StudentController::class, 'create'])->name('students.create');
// Store new student
Route::post('students/', [StudentController::class, 'store'])->name('students.store');
// Find by id
Route::get('students/{id}', [StudentController::class, 'show'])->name('students.show');
// Edit student
Route::get('students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
// Update student
Route::put('students/{id}', [StudentController::class, 'update'])->name('students.update');
// Delete student
Route::delete('students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');
