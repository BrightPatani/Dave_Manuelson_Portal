<?php

namespace App\Enums;

enum CardStatus: string
{
    case Unused = 'unused';
    case Active = 'active';
    case Exhausted = 'exhausted';
    case Disabled = 'disabled';
}

//a scratch card can either be unused, active, exhausted or disabled.