<?php

namespace Tests\Concerns;

use App\Enums\RoleName;
use App\Models\Result;
use App\Models\SchoolClass;
use App\Models\SessionTerm;
use App\Models\Student;
use App\Models\Subject;
use App\Models\TeacherAssignment;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Spatie\Permission\PermissionRegistrar;

trait BuildsSchool
{
    protected function seedRoles(): void
    {
        $this->seed(RoleSeeder::class);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    // Defaults are set explicitly because a freshly created model does not load database defaults.
    protected function makeUser(RoleName $role, array $attributes = []): User
    {
        $user = User::factory()->create(array_merge([
            'is_active' => true,
            'must_change_password' => false,
        ], $attributes));

        $user->assignRole($role->value);

        return $user;
    }

    protected function admin(): User
    {
        return $this->makeUser(RoleName::Admin);
    }

    protected function primaryTeacher(?SchoolClass $class = null): User
    {
        $teacher = $this->makeUser(RoleName::PrimaryClassTeacher);

        $class?->update(['class_teacher_id' => $teacher->id]);

        return $teacher;
    }

    protected function secondaryTeacher(): User
    {
        return $this->makeUser(RoleName::SecondarySubjectTeacher);
    }

    protected function primaryClass(string $name = 'Primary 1'): SchoolClass
    {
        return SchoolClass::factory()->create(['name' => $name, 'section' => 'primary']);
    }

    protected function secondaryClass(string $name = 'JSS 1'): SchoolClass
    {
        return SchoolClass::factory()->create(['name' => $name, 'section' => 'secondary']);
    }

    protected function subject(string $code, string $section = 'both'): Subject
    {
        return Subject::factory()->create([
            'name' => "Subject {$code}",
            'code' => $code,
            'section' => $section,
        ]);
    }

    protected function assign(User $teacher, SchoolClass $class, Subject $subject): TeacherAssignment
    {
        return TeacherAssignment::create([
            'user_id' => $teacher->id,
            'school_class_id' => $class->id,
            'subject_id' => $subject->id,
        ]);
    }

    protected function studentIn(SchoolClass $class): Student
    {
        return Student::factory()->create(['school_class_id' => $class->id]);
    }

    protected function makeResult(Student $student, Subject $subject, bool $published = false): Result
    {
        $term = SessionTerm::firstOrCreate(
            ['session' => '2026/2027', 'term' => 'first'],
            ['is_active' => true]
        );

        return Result::create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'session_term_id' => $term->id,
            'ca_score' => 20,
            'exam_score' => 40,
            'total' => 60,
            'grade' => 'B',
            'is_published' => $published,
        ]);
    }
}