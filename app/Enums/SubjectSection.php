<?php

namespace App\Enums;

enum SubjectSection: string
{
    case Primary = 'primary';
    case Secondary = 'secondary';
    case Both = 'both';

    public function appliesTo(Section $section): bool
    {
        return $this === self::Both || $this->value === $section->value;
    }
}

//a subject can belong to primary, secondary or both.