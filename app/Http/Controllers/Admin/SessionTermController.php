<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SessionTermRequest;
use App\Models\SessionTerm;
use Illuminate\Support\Facades\DB;

class SessionTermController extends Controller
{
    public function index()
    {
        $terms = SessionTerm::orderByDesc('session')->orderBy('term')->get();

        return view('admin.terms.index', compact('terms'));
    }

    public function create()
    {
        return view('admin.terms.form', ['term' => new SessionTerm]);
    }

    public function store(SessionTermRequest $request)
    {
        SessionTerm::create($request->validated());

        return redirect()->route('admin.terms.index')->with('status', 'Term created.');
    }

    public function edit(SessionTerm $sessionTerm)
    {
        return view('admin.terms.form', ['term' => $sessionTerm]);
    }

    public function update(SessionTermRequest $request, SessionTerm $sessionTerm)
    {
        $sessionTerm->update($request->validated());

        return redirect()->route('admin.terms.index')->with('status', 'Term updated.');
    }

    public function activate(SessionTerm $sessionTerm)
    {
        DB::transaction(function () use ($sessionTerm) {
            SessionTerm::query()->update(['is_active' => false]);
            $sessionTerm->update(['is_active' => true]);
        });

        return back()->with('status', $sessionTerm->label() . ' is now the active term.');
    }

    public function destroy(SessionTerm $sessionTerm)
    {
        if ($sessionTerm->is_active) {
            return back()->with('error', 'Activate another term before deleting the active one.');
        }

        if ($sessionTerm->results()->exists()) {
            return back()->with('error', 'Results exist for this term, so it cannot be deleted.');
        }

        $sessionTerm->delete();

        return back()->with('status', 'Term deleted.');
    }
}