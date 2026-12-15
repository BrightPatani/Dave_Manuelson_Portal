<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ClassController extends Controller
{
    public function show(Request $request, SchoolClass $schoolClass)
    {
        $students = $schoolClass->students()->where('is_active', true)->orderBy('full_name')->get();
        $subjects = $this->enterableSubjects($request->user(), $schoolClass);

        return view('teacher.classes.show', compact('schoolClass', 'students', 'subjects'));
    }

    // Placeholder: the score grid for this page is built in Phase 4.
    public function subject(SchoolClass $schoolClass, Subject $subject)
    {
        $studentCount = $schoolClass->students()->where('is_active', true)->count();

        return view('teacher.classes.subject', compact('schoolClass', 'subject', 'studentCount'));
    }

    // Asks the policy about each subject, so the screen and the rules always agree.
    private function enterableSubjects(User $user, SchoolClass $class)
    {
        return Subject::orderBy('name')->get()
            ->filter(fn (Subject $subject) => Gate::forUser($user)->allows('enterResults', [$class, $subject]))
            ->values();
    }
}