<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CheckLog extends Model
{
    protected $fillable = [
        'scratch_card_id', 'student_id', 'admission_number_entered',
        'ip_address', 'successful', 'failure_reason',
    ];

    protected function casts(): array
    {
        return ['successful' => 'boolean'];
    }

    public function scratchCard(): BelongsTo
    {
        return $this->belongsTo(ScratchCard::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}