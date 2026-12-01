<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SubjectRequest;
use App\Models\Subject;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::orderBy('section')->orderBy('name')->get();

        return view('admin.subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('admin.subjects.form', ['subject' => new Subject]);
    }

    public function store(SubjectRequest $request)
    {
        Subject::create($request->validated());

        return redirect()->route('admin.subjects.index')->with('status', 'Subject created.');
    }

    public function edit(Subject $subject)
    {
        return view('admin.subjects.form', compact('subject'));
    }

    public function update(SubjectRequest $request, Subject $subject)
    {
        $subject->update($request->validated());

        return redirect()->route('admin.subjects.index')->with('status', 'Subject updated.');
    }

    public function destroy(Subject $subject)
    {
        if ($subject->results()->exists()) {
            return back()->with('error', 'Results already exist for this subject, so it cannot be deleted.');
        }

        $subject->delete();

        return back()->with('status', 'Subject deleted.');
    }
}