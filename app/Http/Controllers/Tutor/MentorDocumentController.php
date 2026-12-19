<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tutor\UploadMentorDocumentRequest;
use App\Models\TutorDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class MentorDocumentController extends Controller
{
    public function store(UploadMentorDocumentRequest $request): RedirectResponse
    {
        $profile = $request->user()->tutorProfile;
        abort_unless($profile, 404);

        $file = $request->file('document');
        $path = $file->store('tutor-documents/'.$profile->id, 'local');
        $oldPath = null;

        try {
            DB::transaction(function () use ($profile, $request, $path, &$oldPath): void {
                $lockedProfile = $profile->newQuery()->whereKey($profile->id)->lockForUpdate()->firstOrFail();
                $existing = $lockedProfile->documents()->where('type', $request->validated('type'))->lockForUpdate()->first();
                $oldPath = $existing?->file_path;
                $existing?->delete();
                $lockedProfile->documents()->create([
                    'type' => $request->validated('type'),
                    'file_path' => $path,
                    'status' => 'pending',
                ]);

                if (in_array($lockedProfile->verification_status, ['approved', 'changes_requested', 'rejected'], true)) {
                    $lockedProfile->update(['verification_status' => 'draft']);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        if ($oldPath) Storage::disk('local')->delete($oldPath);

        return back()->with('status', 'Document uploaded securely and queued for review.');
    }
}
