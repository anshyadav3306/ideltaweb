<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MentorPayout extends Model
{
    protected $fillable = ['payment_id', 'tutor_profile_id', 'recorded_by', 'amount_minor', 'reference', 'note', 'paid_at'];

    protected function casts(): array { return ['paid_at' => 'datetime']; }
    public function payment(): BelongsTo { return $this->belongsTo(Payment::class); }
    public function tutor(): BelongsTo { return $this->belongsTo(TutorProfile::class, 'tutor_profile_id'); }
    public function admin(): BelongsTo { return $this->belongsTo(User::class, 'recorded_by'); }
}
