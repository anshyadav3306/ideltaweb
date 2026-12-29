<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Append-only evidence of attendance, completion confirmations, and admin decisions. */
class SessionEvent extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['booking_id', 'actor_id', 'event_type', 'occurrence_date', 'note', 'metadata'];

    protected function casts(): array
    {
        return ['occurrence_date' => 'date', 'metadata' => 'array', 'created_at' => 'datetime'];
    }

    public function booking(): BelongsTo { return $this->belongsTo(Booking::class); }
    public function actor(): BelongsTo { return $this->belongsTo(User::class, 'actor_id'); }

    protected function performUpdate(\Illuminate\Database\Eloquent\Builder $query): bool
    {
        throw new \LogicException('Session evidence is append-only.');
    }

    protected function performDeleteOnModel()
    {
        throw new \LogicException('Session evidence is append-only.');
    }
}
