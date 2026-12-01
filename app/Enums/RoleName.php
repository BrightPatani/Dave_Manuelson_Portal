<?php

namespace App\Enums;

enum RoleName: string
{
    case Admin = 'admin';
    case PrimaryClassTeacher = 'primary_class_teacher';
    case SecondarySubjectTeacher = 'secondary_subject_teacher';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::PrimaryClassTeacher => 'Primary class teacher',
            self::SecondarySubjectTeacher => 'Secondary subject teacher',
        };
    }

    public static function teacherRoles(): array
    {
        return [self::PrimaryClassTeacher, self::SecondarySubjectTeacher];
    }
}