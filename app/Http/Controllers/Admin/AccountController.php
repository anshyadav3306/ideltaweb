<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAccountStatusRequest;
use App\Models\User;
use App\Notifications\PanelNotice;
use App\Support\AdminActivity;
use App\Support\TransactionalNotifier;
use App\Models\StatusLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AccountController extends Controller
{
    public function updateStatus(UpdateAccountStatusRequest $request, User $user): RedirectResponse
    {
        abort_unless(in_array($user->role?->value, ['student', 'tutor'], true), 404);
        abort_if($request->user()->is($user), 403);
        $data = $request->validated();

        DB::transaction(function () use ($request, $user, $data): void {
            $account = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            if (! in_array($account->role?->value, ['student', 'tutor'], true)) {
                throw ValidationException::withMessages(['status' => 'Only student and mentor accounts can be changed here.']);
            }
            if ($account->status === $data['status']) {
                throw ValidationException::withMessages(['status' => 'This account already has that status.']);
            }

            $previous = $account->status;
            $account->forceFill(['status' => $data['status']])->save();
            StatusLog::create([
                'loggable_type' => $account->getMorphClass(),
                'loggable_id' => $account->id,
                'from_status' => $previous,
                'to_status' => $data['status'],
                'actor_id' => $request->user()->id,
                'note' => $data['reason'] ?? null,
                'created_at' => now(),
            ]);
            AdminActivity::record('account.status_changed', $account, [
                'from' => $previous,
                'to' => $data['status'],
                'reason' => $data['reason'] ?? null,
            ]);

            TransactionalNotifier::send($account, new PanelNotice(
                $data['status'] === 'suspended' ? 'Account temporarily unavailable' : 'Account access restored',
                $data['status'] === 'suspended'
                    ? 'Your iDelta account has been suspended. Contact support if you need help.'
                    : 'Your iDelta account is active again and you can sign in.',
                null,
                'account_updates',
            ));
        });

        return back()->with('status', $data['status'] === 'suspended' ? 'Account suspended.' : 'Account reactivated.');
    }
}
