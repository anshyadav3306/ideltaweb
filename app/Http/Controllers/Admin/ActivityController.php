<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'action' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $logs = AuditLog::query()->with('actor')->latest('created_at')
            ->when($filters['q'] ?? null, function ($query, string $term): void {
                $query->where(fn ($search) => $search->where('action', 'like', "%{$term}%")
                    ->orWhereHas('actor', fn ($actor) => $actor->where('name', 'like', "%{$term}%")));
            })
            ->when($filters['action'] ?? null, fn ($query, string $action) => $query->where('action', $action))
            ->paginate(25)->withQueryString();

        $actions = AuditLog::query()->select('action')->distinct()->orderBy('action')->pluck('action');

        return view('panels.admin.activity', compact('logs', 'filters', 'actions'));
    }
}
