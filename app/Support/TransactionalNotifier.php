<?php

namespace App\Support;

use App\Notifications\PanelNotice;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class TransactionalNotifier
{
    public static function send(User $user, PanelNotice $notice): void
    {
        Notification::sendNow($user, $notice, ['database']);

        if (in_array('mail', $notice->via($user), true)) {
            DB::afterCommit(fn () => Notification::sendNow($user, $notice, ['mail']));
        }
    }
}
