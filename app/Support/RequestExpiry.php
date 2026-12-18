<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class RequestExpiry
{
    private const KEY = 'request_expiry_hours';

    public static function hours(): int
    {
        $value = DB::table('settings')->where('key', self::KEY)->value('value');

        return max(1, (int) ($value ?? config('idelta.requests.expiry_hours', 24)));
    }

    public static function update(int $hours): void
    {
        DB::table('settings')->updateOrInsert(['key' => self::KEY], ['value' => (string) $hours]);
    }
}
