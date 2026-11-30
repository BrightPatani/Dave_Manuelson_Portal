<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UploadLog extends Model
{
    protected $fillable = [
        'user_id', 'school_class_id', 'subject_id', 'session_term_id',
        'type', 'filename', 'rows_imported', 'rows_failed', 'errors',
    ];

    protected function casts(): array
    {
        return ['errors' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function sessionTerm(): BelongsTo
    {
        return $this->belongsTo(SessionTerm::class);
    }
}