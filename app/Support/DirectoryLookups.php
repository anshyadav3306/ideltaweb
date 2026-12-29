<?php

namespace App\Support;

use App\Models\Board;
use App\Models\ClassLevel;
use App\Models\Locality;
use App\Models\Stream;
use App\Models\Subject;

class DirectoryLookups
{
    public static function subjects()
    {
        return Subject::query()->orderBy('name')->get(['id', 'name']);
    }

    public static function classes()
    {
        return ClassLevel::query()->orderBy('sort')->get(['id', 'name', 'group']);
    }

    public static function boards()
    {
        return Board::query()->orderBy('name')->get(['id', 'name']);
    }

    public static function streams()
    {
        return Stream::query()->orderBy('name')->get(['id', 'name']);
    }

    public static function localities()
    {
        return Locality::query()->where('active', true)->orderBy('name')->get(['id', 'name']);
    }
}
