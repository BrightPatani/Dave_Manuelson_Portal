<?php

namespace App\Enums;

enum Section: string
{
    case Primary = 'primary';
    case Secondary = 'secondary';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}

//a section can either be primary or secondary.