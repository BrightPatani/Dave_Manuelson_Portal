<?php

namespace App\Models;

use App\Enums\CardStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ScratchCard extends Model
{
    protected $fillable = [
        'serial', 'pin', 'batch', 'session_term_id', 'bound_student_id',
        'uses_count', 'max_uses', 'status', 'first_used_at',
    ];

    protected $hidden = ['pin'];

    protected function casts(): array
    {
        return [
            'pin' => 'hashed',
            'status' => CardStatus::class,
            'first_used_at' => 'datetime',
        ];
    }

    public function remainingUses(): int
    {
        return max(0, $this->max_uses - $this->uses_count);
    }

    public function sessionTerm(): BelongsTo
    {
        return $this->belongsTo(SessionTerm::class);
    }

    public function boundStudent(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'bound_student_id');
    }

    public function checkLogs(): HasMany
    {
        return $this->hasMany(CheckLog::class);
    }
}