<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleName;
use App\Enums\Section;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BulkAssignmentRequest;
use App\Http\Requests\Admin\ClassAssignmentRequest;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use App\Services\AssignmentService;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index(Request $request, AssignmentService $service)
    {
        $classes = SchoolClass::where('section', Section::Secondary->value)->orderBy('id')->get();
        $selected = $classes->firstWhere('id', $request->integer('class')) ?? $classes->first();

        $subjects = $service->secondarySubjects();
        $teachers = User::role(RoleName::SecondarySubjectTeacher->value)->orderBy('name')->get();
        $current = $selected
            ? $selected->assignments()->pluck('user_id', 'subject_id')
            : collect();

        return view('admin.assignments.index', compact('classes', 'selected', 'subjects', 'teachers', 'current'));
    }

    public function updateClass(ClassAssignmentRequest $request, SchoolClass $schoolClass, AssignmentService $service)
    {
        abort_unless($schoolClass->section === Section::Secondary, 404);

        $service->syncClass($schoolClass, $request->validated()['teachers'] ?? []);

        return redirect()
            ->route('admin.assignments.index', ['class' => $schoolClass->id])
            ->with('status', $schoolClass->name . ' assignments saved.');
    }

    public function bulk(BulkAssignmentRequest $request, AssignmentService $service)
    {
        $data = $request->validated();

        $result = $service->assignToClasses(
            (int) $data['teacher_id'],
            (int) $data['subject_id'],
            $data['class_ids']
        );

        $teacher = User::find($data['teacher_id']);
        $subject = Subject::find($data['subject_id']);

        return back()->with('status', sprintf(
            '%s now teaches %s: %d new, %d replaced, %d unchanged.',
            $teacher->name, $subject->name, $result['created'], $result['replaced'], $result['unchanged']
        ));
    }
}