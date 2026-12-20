<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentProfile extends Model
{
    protected $fillable = ['user_id', 'date_of_birth', 'class_level_id', 'board_id', 'stream_id', 'locality_id', 'parent_name', 'parent_phone', 'consent_at'];

    protected function casts(): array
    {
        return ['date_of_birth' => 'date', 'consent_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function classLevel(): BelongsTo { return $this->belongsTo(ClassLevel::class); }
    public function board(): BelongsTo { return $this->belongsTo(Board::class); }
    public function stream(): BelongsTo { return $this->belongsTo(Stream::class); }
    public function locality(): BelongsTo { return $this->belongsTo(Locality::class); }
}
