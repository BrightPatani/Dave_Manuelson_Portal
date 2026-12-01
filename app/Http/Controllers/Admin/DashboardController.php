<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\SessionTerm;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'studentCount' => Student::count(),
            'classCount' => SchoolClass::count(),
            'subjectCount' => Subject::count(),
            'teacherCount' => User::role([
                RoleName::PrimaryClassTeacher->value,
                RoleName::SecondarySubjectTeacher->value,
            ])->count(),
            'currentTerm' => SessionTerm::current(),
        ]);
    }
}