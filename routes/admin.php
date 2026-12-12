<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\SectionSettingController;
use App\Http\Controllers\Admin\SessionTermController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\StudentImportController;
use App\Http\Controllers\Admin\AssignmentController;
use App\Http\Controllers\Admin\classTeacherController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', DashboardController::class)->name('dashboard');

// Score settings by section
Route::get('sections', [SectionSettingController::class, 'edit'])->name('sections.edit');
Route::put('sections', [SectionSettingController::class, 'update'])->name('sections.update');

// Classes
Route::get('classes', [SchoolClassController::class, 'index'])->name('classes.index');
Route::get('classes/create', [SchoolClassController::class, 'create'])->name('classes.create');
Route::post('classes', [SchoolClassController::class, 'store'])->name('classes.store');
Route::get('classes/{school_class}/edit', [SchoolClassController::class, 'edit'])->name('classes.edit');
Route::put('classes/{school_class}', [SchoolClassController::class, 'update'])->name('classes.update');
Route::delete('classes/{school_class}', [SchoolClassController::class, 'destroy'])->name('classes.destroy');

// Subjects
Route::get('subjects', [SubjectController::class, 'index'])->name('subjects.index');
Route::get('subjects/create', [SubjectController::class, 'create'])->name('subjects.create');
Route::post('subjects', [SubjectController::class, 'store'])->name('subjects.store');
Route::get('subjects/{subject}/edit', [SubjectController::class, 'edit'])->name('subjects.edit');
Route::put('subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
Route::delete('subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');

// Sessions and terms
Route::get('terms', [SessionTermController::class, 'index'])->name('terms.index');
Route::get('terms/create', [SessionTermController::class, 'create'])->name('terms.create');
Route::post('terms', [SessionTermController::class, 'store'])->name('terms.store');
Route::get('terms/{session_term}/edit', [SessionTermController::class, 'edit'])->name('terms.edit');
Route::put('terms/{session_term}', [SessionTermController::class, 'update'])->name('terms.update');
Route::post('terms/{session_term}/activate', [SessionTermController::class, 'activate'])->name('terms.activate');
Route::delete('terms/{session_term}', [SessionTermController::class, 'destroy'])->name('terms.destroy');

// Teachers
Route::get('teachers', [TeacherController::class, 'index'])->name('teachers.index');
Route::get('teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
Route::post('teachers', [TeacherController::class, 'store'])->name('teachers.store');
Route::get('teachers/{teacher}/edit', [TeacherController::class, 'edit'])->name('teachers.edit');
Route::put('teachers/{teacher}', [TeacherController::class, 'update'])->name('teachers.update');
Route::post('teachers/{teacher}/reset-password', [TeacherController::class, 'resetPassword'])->name('teachers.reset-password');
Route::post('teachers/{teacher}/toggle-active', [TeacherController::class, 'toggleActive'])->name('teachers.toggle-active');

// Students
Route::get('students', [StudentController::class, 'index'])->name('students.index');
Route::get('students/import', [StudentImportController::class, 'create'])->name('students.import.create');
Route::post('students/import', [StudentImportController::class, 'store'])->name('students.import.store');
Route::get('students/import/template', [StudentImportController::class, 'template'])->name('students.import.template');
Route::get('students/import/{upload_log}', [StudentImportController::class, 'show'])->name('students.import.show');
Route::get('students/import/{upload_log}/errors', [StudentImportController::class, 'errors'])->name('students.import.errors');

// Class teachers (primary)
Route::get('class-teachers', [ClassTeacherController::class, 'edit'])->name('class-teachers.edit');
Route::put('class-teachers', [ClassTeacherController::class, 'update'])->name('class-teachers.update');

// Subject teachers (secondary)
Route::get('assignments', [AssignmentController::class, 'index'])->name('assignments.index');
Route::put('assignments/classes/{school_class}', [AssignmentController::class, 'updateClass'])->name('assignments.update-class');
Route::post('assignments/bulk', [AssignmentController::class, 'bulk'])->name('assignments.bulk');