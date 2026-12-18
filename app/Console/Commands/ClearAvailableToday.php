<?php

namespace App\Console\Commands;

use App\Models\TutorProfile;
use Illuminate\Console\Command;

class ClearAvailableToday extends Command
{
    protected $signature = 'idelta:clear-available-today';

    protected $description = 'Clear mentor availability marked for today';

    public function handle(): int
    {
        TutorProfile::query()->where('available_today', true)->update([
            'available_today' => false,
            'available_until' => null,
        ]);

        $this->info('Today-only mentor availability cleared.');

        return self::SUCCESS;
    }
}
