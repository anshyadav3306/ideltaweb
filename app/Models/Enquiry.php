<?php

namespace App\Models;

use App\Enums\RequestMode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Enquiry extends Model
{
    protected $fillable = [
        'type', 'submission_token', 'student_id', 'tutor_profile_id', 'subject_id', 'class_level_id', 'board_id', 'stream_id', 'locality_id',
        'preferred_mode', 'duration_minutes', 'preferred_day', 'preferred_weekdays', 'preferred_time', 'message', 'image_path',
        'status', 'expires_at',
    ];

    protected function casts(): array
    {
        return ['preferred_day' => 'date', 'preferred_weekdays' => 'array', 'expires_at' => 'datetime', 'preferred_mode' => RequestMode::class];
    }

    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
    public function tutor(): BelongsTo { return $this->belongsTo(TutorProfile::class, 'tutor_profile_id'); }
    public function subject(): BelongsTo { return $this->belongsTo(Subject::class); }
    public function classLevel(): BelongsTo { return $this->belongsTo(ClassLevel::class); }
    public function board(): BelongsTo { return $this->belongsTo(Board::class); }
    public function stream(): BelongsTo { return $this->belongsTo(Stream::class); }
    public function locality(): BelongsTo { return $this->belongsTo(Locality::class); }
    public function statusLogs(): MorphMany { return $this->morphMany(StatusLog::class, 'loggable')->orderBy('created_at'); }
    public function booking(): HasOne { return $this->hasOne(Booking::class); }
}
