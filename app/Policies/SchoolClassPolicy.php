<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Enums\Section;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\TeacherAssignment;
use App\Models\User;

class SchoolClassPolicy
{
    // Runs before every check: disabled accounts fail, admins pass.
    public function before(User $user, string $ability): ?bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->hasRole(RoleName::Admin->value)) {
            return true;
        }

        return null;
    }

    // See the class list.
    public function viewStudents(User $user, SchoolClass $class): bool
    {
        return match ($class->section) {
            Section::Primary => $this->isClassTeacher($user, $class),
            Section::Secondary => $this->teachesInClass($user, $class),
        };
    }

    // Enter or edit results for one subject in this class.
    public function enterResults(User $user, SchoolClass $class, Subject $subject): bool
    {
        return match ($class->section) {
            Section::Primary => $this->isClassTeacher($user, $class)
                && $subject->section->appliesTo(Section::Primary),
            Section::Secondary => $this->isAssigned($user, $class, $subject),
        };
    }

    private function isClassTeacher(User $user, SchoolClass $class): bool
    {
        return $user->hasRole(RoleName::PrimaryClassTeacher->value)
            && (int) $class->class_teacher_id === (int) $user->id;
    }

    private function teachesInClass(User $user, SchoolClass $class): bool
    {
        return $user->hasRole(RoleName::SecondarySubjectTeacher->value)
            && TeacherAssignment::where('user_id', $user->id)
                ->where('school_class_id', $class->id)
                ->exists();
    }

    private function isAssigned(User $user, SchoolClass $class, Subject $subject): bool
    {
        return $user->hasRole(RoleName::SecondarySubjectTeacher->value)
            && TeacherAssignment::where('user_id', $user->id)
                ->where('school_class_id', $class->id)
                ->where('subject_id', $subject->id)
                ->exists();
    }
}