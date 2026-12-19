<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Support\RequestExpiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function show(): View
    {
        return view('panels.admin.settings', ['expiryHours' => RequestExpiry::hours()]);
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $hours = (int) $request->validated('expiry_hours');

        DB::transaction(function () use ($hours): void {
            RequestExpiry::update($hours);
            DB::table('audit_logs')->insert([
                'actor_id' => auth()->id(),
                'action' => 'settings.request_expiry_updated',
                'meta' => json_encode(['hours' => $hours], JSON_THROW_ON_ERROR),
                'ip' => request()->ip(),
                'created_at' => now(),
            ]);
        });

        return back()->with('status', 'Settings saved.');
    }
}
