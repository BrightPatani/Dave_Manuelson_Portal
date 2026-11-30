<?php

namespace App\Models;

use App\Enums\TermName;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SessionTerm extends Model
{
    protected $fillable = ['session', 'term', 'is_active'];

    protected function casts(): array
    {
        return [
            'term' => TermName::class,
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public static function current(): ?self
    {
        return static::active()->first();
    }

    public function label(): string
    {
        return $this->session . ' ' . $this->term->label();
    }

    public function results(): HasMany
    {
        return $this->hasMany(Result::class);
    }
}