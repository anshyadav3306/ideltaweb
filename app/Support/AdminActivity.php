<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AdminActivity
{
    public static function record(string $action, Model $target, array $details = []): void
    {
        DB::table('audit_logs')->insert([
            'actor_id' => auth()->id(),
            'action' => $action,
            'target_type' => $target->getMorphClass(),
            'target_id' => $target->getKey(),
            'meta' => json_encode($details, JSON_THROW_ON_ERROR),
            'ip' => request()->ip(),
            'created_at' => now(),
        ]);
    }
}
