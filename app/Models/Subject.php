<?php

namespace App\Models;

use App\Enums\SubjectSection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subject extends Model
{
    protected $fillable = ['name', 'code', 'section'];
    use HasFactory;

    protected function casts(): array
    {
        return ['section' => SubjectSection::class];
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(TeacherAssignment::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(Result::class);
    }
}