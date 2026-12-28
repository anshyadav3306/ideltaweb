<?php

namespace App\Support;

use App\Models\Board;
use App\Models\ClassLevel;
use App\Models\Locality;
use App\Models\Stream;
use App\Models\Subject;
use Illuminate\Support\Facades\Cache;

class DirectoryLookups
{
    private const TTL_MINUTES = 10;

    public static function subjects()
    {
        return Cache::remember('directory-lookups.subjects', now()->addMinutes(self::TTL_MINUTES),
            fn () => Subject::query()->orderBy('name')->get(['id', 'name']));
    }

    public static function classes()
    {
        return Cache::remember('directory-lookups.classes', now()->addMinutes(self::TTL_MINUTES),
            fn () => ClassLevel::query()->orderBy('sort')->get(['id', 'name', 'group']));
    }

    public static function boards()
    {
        return Cache::remember('directory-lookups.boards', now()->addMinutes(self::TTL_MINUTES),
            fn () => Board::query()->orderBy('name')->get(['id', 'name']));
    }

    public static function streams()
    {
        return Cache::remember('directory-lookups.streams', now()->addMinutes(self::TTL_MINUTES),
            fn () => Stream::query()->orderBy('name')->get(['id', 'name']));
    }

    public static function localities()
    {
        return Cache::remember('directory-lookups.localities', now()->addMinutes(self::TTL_MINUTES),
            fn () => Locality::query()->where('active', true)->orderBy('name')->get(['id', 'name']));
    }
}
