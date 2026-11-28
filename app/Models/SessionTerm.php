<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionTerm extends Model
{
    protected $fillable = ['session', 'term', 'is_active'];
}
