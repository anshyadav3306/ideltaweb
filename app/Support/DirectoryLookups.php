<?php

namespace App\Support;

use App\Models\Board;
use App\Models\ClassLevel;
use App\Models\Locality;
use App\Models\Stream;
use App\Models\Subject;
use Illuminate\Support\Facades\Cache;
use Throwable;

class DirectoryLookups
{
    private const TTL_MINUTES = 10;

    public static function subjects()
    {
        return self::remember('directory-lookups.subjects', fn () => Subject::query()->orderBy('name')->get(['id', 'name']));
    }

    public static function classes()
    {
        return self::remember('directory-lookups.classes', fn () => ClassLevel::query()->orderBy('sort')->get(['id', 'name', 'group']));
    }

    public static function boards()
    {
        return self::remember('directory-lookups.boards', fn () => Board::query()->orderBy('name')->get(['id', 'name']));
    }

    public static function streams()
    {
        return self::remember('directory-lookups.streams', fn () => Stream::query()->orderBy('name')->get(['id', 'name']));
    }

    public static function localities()
    {
        return self::remember('directory-lookups.localities', fn () => Locality::query()->where('active', true)->orderBy('name')->get(['id', 'name']));
    }

    private static function remember(string $key, callable $fallback)
    {
        try {
            return Cache::remember($key, now()->addMinutes(self::TTL_MINUTES), $fallback);
        } catch (Throwable) {
            return $fallback();
        }
    }
}
