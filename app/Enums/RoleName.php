<?php

namespace App\Enums;

enum RoleName: string
{
    case Admin = 'admin';
    case PrimaryClassTeacher = 'primary_class_teacher';
    case SecondarySubjectTeacher = 'secondary_subject_teacher';
}