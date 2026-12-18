<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class StatusLog extends Model
{
    public $timestamps = false;
    protected $fillable = ['loggable_type', 'loggable_id', 'from_status', 'to_status', 'actor_id', 'note', 'created_at'];
    protected function casts(): array { return ['created_at' => 'datetime']; }
    public function loggable(): MorphTo { return $this->morphTo(); }
    public function actor(): BelongsTo { return $this->belongsTo(User::class, 'actor_id'); }
}
