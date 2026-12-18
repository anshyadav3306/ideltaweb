<?php

namespace App\Console\Commands;

use App\Models\Enquiry;
use App\Notifications\PanelNotice;
use App\Support\TransactionalNotifier;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireOverdueEnquiries extends Command
{
    protected $signature = 'idelta:expire-requests';
    protected $description = 'Expire student requests that were not accepted in time';

    public function handle(): int
    {
        Enquiry::query()->whereIn('status', ['new', 'awaiting_tutor'])
            ->whereNotNull('expires_at')->where('expires_at', '<=', now())->orderBy('id')
            ->chunkById(100, function ($enquiries): void {
                foreach ($enquiries as $enquiry) {
                    DB::transaction(function () use ($enquiry): void {
                        $locked = Enquiry::query()->whereKey($enquiry->id)->lockForUpdate()->first();
                        if (! $locked || ! in_array($locked->status, ['new', 'awaiting_tutor'], true) || ! $locked->expires_at?->isPast()) return;

                        $from = $locked->status;
                        $locked->update(['status' => 'expired']);
                        $locked->statusLogs()->create([
                            'from_status' => $from,
                            'to_status' => 'expired',
                            'actor_id' => null,
                            'note' => 'Request expired because no mentor accepted it before the expiry time.',
                        ]);

                        if ($locked->student) {
                            TransactionalNotifier::send($locked->student, new PanelNotice(
                                'Request expired',
                                'Your request expired before a mentor accepted it. You can send a new request if you still need help.',
                                route('student.requests.show', $locked),
                                'request_updates',
                            ));
                        }
                    });
                }
            });

        $this->info('Overdue student requests processed.');

        return self::SUCCESS;
    }
}
