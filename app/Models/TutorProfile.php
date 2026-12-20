<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TutorProfile extends Model
{
    protected $fillable = [
        'user_id', 'slug', 'headline', 'about', 'experience_years', 'qualification',
        'fee_home_monthly', 'modes', 'verification_status',
    ];

    protected function casts(): array
    {
        return ['available_today' => 'boolean', 'available_until' => 'datetime', 'modes' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rates(): HasMany
    {
        return $this->hasMany(TutorRate::class, 'tutor_profile_id')->orderBy('duration_minutes');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(TutorDocument::class, 'tutor_profile_id');
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class, 'tutor_profile_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'tutor_profile_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'tutor_profile_id');
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'tutor_subjects')->withPivot(['class_level_id', 'board_id', 'stream_id']);
    }

    public function localities(): BelongsToMany
    {
        return $this->belongsToMany(Locality::class, 'tutor_localities');
    }

    public function savedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saved_tutors', 'tutor_profile_id', 'student_id')->withPivot('created_at');
    }
}
