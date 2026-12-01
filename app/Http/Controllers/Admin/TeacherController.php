<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TeacherRequest;
use App\Models\User;
use App\Support\TemporaryPassword;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = User::role(array_map(fn (RoleName $r) => $r->value, RoleName::teacherRoles()))
            ->with(['roles', 'classesTaught'])
            ->withCount('assignments')
            ->orderBy('name')
            ->get();

        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers.form', ['teacher' => new User]);
    }

    public function store(TeacherRequest $request)
    {
        $data = $request->validated();
        $password = TemporaryPassword::generate();

        $teacher = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $password,
            'is_active' => true,
            'must_change_password' => true,
        ]);
        $teacher->assignRole($data['role']);

        return redirect()->route('admin.teachers.index')
            ->with('status', 'Teacher account created.')
            ->with('credentials', $this->credentials($teacher, $password));
    }

    public function edit(User $teacher)
    {
        $this->ensureTeacher($teacher);

        return view('admin.teachers.form', compact('teacher'));
    }

    public function update(TeacherRequest $request, User $teacher)
    {
        $this->ensureTeacher($teacher);
        $data = $request->validated();

        $roleChanged = ! $teacher->hasRole($data['role']);
        if ($roleChanged && ($teacher->classesTaught()->exists() || $teacher->assignments()->exists())) {
            return back()->withInput()->with(
                'error',
                'This teacher still has a class or subject assignment. Remove it before changing the role.'
            );
        }

        $teacher->update(['name' => $data['name'], 'email' => $data['email']]);

        if ($roleChanged) {
            $teacher->syncRoles([$data['role']]);
        }

        return redirect()->route('admin.teachers.index')->with('status', 'Teacher updated.');
    }

    public function resetPassword(User $teacher)
    {
        $this->ensureTeacher($teacher);

        $password = TemporaryPassword::generate();
        $teacher->update(['password' => $password, 'must_change_password' => true]);
        $this->endSessions($teacher);

        return back()
            ->with('status', 'Password reset.')
            ->with('credentials', $this->credentials($teacher, $password));
    }

    public function toggleActive(User $teacher)
    {
        $this->ensureTeacher($teacher);

        $teacher->update(['is_active' => ! $teacher->is_active]);

        if (! $teacher->is_active) {
            $this->endSessions($teacher);
        }

        return back()->with('status', $teacher->name . ($teacher->is_active ? ' can log in again.' : ' has been disabled.'));
    }

    private function ensureTeacher(User $user): void
    {
        abort_unless($user->hasAnyRole(array_map(fn (RoleName $r) => $r->value, RoleName::teacherRoles())), 404);
    }

    private function credentials(User $teacher, string $password): array
    {
        return ['name' => $teacher->name, 'email' => $teacher->email, 'password' => $password];
    }

    // Signs the teacher out of every device, if sessions are stored in the database.
    private function endSessions(User $teacher): void
    {
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $teacher->id)->delete();
        }
    }
}