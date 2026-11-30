<?php

namespace App\Models;

use App\Enums\Section;
use Illuminate\Database\Eloquent\Model;

class SectionSetting extends Model
{
    protected $fillable = ['section', 'ca_max', 'exam_max'];

    protected function casts(): array
    {
        return ['section' => Section::class];
    }

    public static function forSection(Section $section): self
    {
        return static::firstOrCreate(['section' => $section->value]);
    }
}