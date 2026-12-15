<?php

use App\Http\Controllers\Teacher\ClassController;
use App\Http\Controllers\Teacher\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

Route::get('classes/{school_class}', [ClassController::class, 'show'])
    ->middleware('can:viewStudents,school_class')
    ->name('classes.show');

Route::get('classes/{school_class}/subjects/{subject}', [ClassController::class, 'subject'])
    ->middleware('can:enterResults,school_class,subject')
    ->name('classes.subject');