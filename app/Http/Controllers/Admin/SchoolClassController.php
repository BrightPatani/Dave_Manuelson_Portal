<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SchoolClassRequest;
use App\Models\SchoolClass;

class SchoolClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::withCount('students')
            ->with('classTeacher')
            ->orderBy('section')
            ->orderBy('id')
            ->get();

        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        return view('admin.classes.form', ['class' => new SchoolClass]);
    }

    public function store(SchoolClassRequest $request)
    {
        SchoolClass::create($request->validated());

        return redirect()->route('admin.classes.index')->with('status', 'Class created.');
    }

    public function edit(SchoolClass $schoolClass)
    {
        return view('admin.classes.form', ['class' => $schoolClass]);
    }

    public function update(SchoolClassRequest $request, SchoolClass $schoolClass)
    {
        $schoolClass->update($request->validated());

        return redirect()->route('admin.classes.index')->with('status', 'Class updated.');
    }

    public function destroy(SchoolClass $schoolClass)
    {
        if ($schoolClass->students()->exists()) {
            return back()->with('error', 'This class still has students. Move or remove them first.');
        }

        $schoolClass->delete();

        return back()->with('status', 'Class deleted.');
    }
}