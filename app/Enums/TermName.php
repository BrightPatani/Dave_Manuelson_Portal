<?php

namespace App\Enums;

enum TermName: string
{
    case First = 'first';
    case Second = 'second';
    case Third = 'third';

    public function label(): string
    {
        return ucfirst($this->value) . ' Term';
    }
}

//a term can either be first, second or third.