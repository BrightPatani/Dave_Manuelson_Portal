<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleName;
use App\Enums\Section;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClassTeacherRequest;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ClassTeacherController extends Controller
{
    public function edit()
    {
        $classes = SchoolClass::where('section', Section::Primary->value)
            ->withCount('students')
            ->orderBy('id')
            ->get();

        $teachers = User::role(RoleName::PrimaryClassTeacher->value)->orderBy('name')->get();

        return view('admin.class-teachers.edit', compact('classes', 'teachers'));
    }

    public function update(ClassTeacherRequest $request)
    {
        $teachers = $request->validated()['teachers'];

        DB::transaction(function () use ($teachers) {
            SchoolClass::where('section', Section::Primary->value)->get()->each(function (SchoolClass $class) use ($teachers) {
                if (array_key_exists($class->id, $teachers)) {
                    $class->update(['class_teacher_id' => $teachers[$class->id] ?: null]);
                }
            });
        });

        return back()->with('status', 'Class teachers saved.');
    }
}