<?php

namespace App\Models;

use App\Enums\RequestMode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'enquiry_id', 'tutor_profile_id', 'student_id', 'mode', 'duration_minutes', 'quoted_fee',
        'starts_at', 'meeting_link', 'status', 'recurring_weekdays', 'schedule_ends_at', 'subject_id', 'class_level_id', 'invitation_message',
    ];

    protected function casts(): array { return ['starts_at' => 'datetime', 'schedule_ends_at' => 'datetime', 'recurring_weekdays' => 'array', 'mode' => RequestMode::class]; }
    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
    public function tutor(): BelongsTo { return $this->belongsTo(TutorProfile::class, 'tutor_profile_id'); }
    public function enquiry(): BelongsTo { return $this->belongsTo(Enquiry::class); }
    public function subject(): BelongsTo { return $this->belongsTo(Subject::class); }
    public function classLevel(): BelongsTo { return $this->belongsTo(ClassLevel::class); }
    public function review(): HasOne { return $this->hasOne(Review::class); }
    public function payment(): HasOne { return $this->hasOne(Payment::class); }
    public function statusLogs(): MorphMany { return $this->morphMany(StatusLog::class, 'loggable')->orderBy('created_at'); }
    public function sessionEvents(): HasMany { return $this->hasMany(SessionEvent::class)->orderBy('created_at'); }

    public function studentMeetingLink(): ?string
    {
        if ($this->mode?->value !== 'online' || ! in_array($this->status, ['scheduled', 'completed'], true)) {
            return null;
        }

        if ((float) $this->quoted_fee > 0 && $this->payment?->status !== 'paid') {
            return null;
        }

        $link = (string) $this->meeting_link;

        return parse_url($link, PHP_URL_SCHEME) === 'https' ? $link : null;
    }
}
