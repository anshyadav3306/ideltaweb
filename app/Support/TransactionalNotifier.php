<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Notifications\Notification as BaseNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class TransactionalNotifier
{
    public static function send(User $user, BaseNotification $notice): void
    {
        DB::afterCommit(function () use ($user, $notice): void {
            defer(function () use ($user, $notice): void {
                Notification::sendNow($user, $notice, ['database']);

                if (in_array('mail', $notice->via($user), true)) {
                    Notification::sendNow($user, $notice, ['mail']);
                }
            });
        });
    }
}
