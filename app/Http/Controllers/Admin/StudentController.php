<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $term = $request->string('q')->trim()->toString();
        $like = '%' . addcslashes($term, '%_\\') . '%';

        $students = Student::with('schoolClass')
            ->when($term !== '', function ($query) use ($like) {
                $query->where(function ($q) use ($like) {
                    $q->where('full_name', 'like', $like)
                        ->orWhere('admission_number', 'like', $like);
                });
            })
            ->when($request->filled('class'), fn ($query) => $query->where('school_class_id', $request->integer('class')))
            ->orderBy('school_class_id')
            ->orderBy('full_name')
            ->paginate(25)
            ->withQueryString();

        $classes = SchoolClass::orderBy('section')->orderBy('id')->get();

        return view('admin.students.index', compact('students', 'classes'));
    }
}