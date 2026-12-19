<?php

namespace App\Support;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class AdminDirectory
{
    public static function page(
        string $title,
        string $description,
        string $route,
        LengthAwarePaginator $records,
        callable $mapRow,
        array $filters,
        array $statuses = [],
        array $extraFilters = [],
    ): View {
        $records->through($mapRow)->appends($filters);

        return view('panels.admin.directory', compact(
            'title', 'description', 'route', 'records', 'filters', 'statuses', 'extraFilters',
        ));
    }
}
