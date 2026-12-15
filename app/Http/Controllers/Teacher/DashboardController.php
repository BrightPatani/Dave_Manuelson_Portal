<?php

namespace App\Http\Controllers\Teacher;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $primaryClasses = $user->hasRole(RoleName::PrimaryClassTeacher->value)
            ? $user->classesTaught()->withCount('students')->orderBy('id')->get()
            : collect();

        $assignments = $user->hasRole(RoleName::SecondarySubjectTeacher->value)
            ? $user->assignments()
                ->with(['schoolClass', 'subject'])
                ->orderBy('school_class_id')
                ->get()
                ->groupBy('school_class_id')
            : collect();

        return view('teacher.dashboard', compact('primaryClasses', 'assignments'));
    }
}