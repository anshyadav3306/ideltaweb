<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RefundRequest extends Model
{
    protected $fillable = ['payment_id', 'student_id', 'reason', 'status', 'reviewed_by', 'admin_note', 'provider_refund_id', 'reviewed_at'];

    protected function casts(): array { return ['reviewed_at' => 'datetime']; }
    public function payment(): BelongsTo { return $this->belongsTo(Payment::class); }
    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
    public function reviewer(): BelongsTo { return $this->belongsTo(User::class, 'reviewed_by'); }
}
