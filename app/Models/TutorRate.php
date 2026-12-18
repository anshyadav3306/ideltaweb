<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TutorRate extends Model
{
    public $timestamps = false;
    protected $fillable = ['tutor_profile_id', 'duration_minutes', 'fee_inr'];
    public function tutor(): BelongsTo { return $this->belongsTo(TutorProfile::class, 'tutor_profile_id'); }
}
