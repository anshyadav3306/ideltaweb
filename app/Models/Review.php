<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = ['booking_id', 'student_id', 'tutor_profile_id', 'rating_overall', 'rating_qualification', 'rating_expertise', 'rating_communication', 'rating_value', 'comment', 'status'];

    public function booking(): BelongsTo { return $this->belongsTo(Booking::class); }
    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
    public function tutor(): BelongsTo { return $this->belongsTo(TutorProfile::class, 'tutor_profile_id'); }
}
