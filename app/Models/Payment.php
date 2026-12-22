<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Payment extends Model
{
    protected $fillable = [
        'booking_id', 'student_id', 'tutor_profile_id', 'amount_minor', 'currency', 'status',
        'provider', 'provider_order_id', 'provider_payment_id', 'receipt', 'paid_at',
    ];

    protected function casts(): array
    {
        return ['paid_at' => 'datetime'];
    }

    public function booking(): BelongsTo { return $this->belongsTo(Booking::class); }
    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
    public function tutor(): BelongsTo { return $this->belongsTo(TutorProfile::class, 'tutor_profile_id'); }
    public function payout(): HasOne { return $this->hasOne(MentorPayout::class); }
    public function refundRequest(): HasOne { return $this->hasOne(RefundRequest::class); }
}
