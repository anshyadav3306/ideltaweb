<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class AvatarController extends Controller
{
    public function show(User $user): Response
    {
        $isApprovedMentor = $user->role === UserRole::Tutor
            && $user->status === 'active'
            && $user->tutorProfile?->verification_status === 'approved';
        $isOwnerOrAdmin = auth()->check() && (
            (int) auth()->id() === (int) $user->id
            || in_array(auth()->user()->role?->value, ['admin', 'staff'], true)
        );

        abort_unless($isApprovedMentor || $isOwnerOrAdmin, 404);
        abort_unless($user->avatar_path && str_starts_with($user->avatar_path, 'avatars/') && Storage::disk('public')->exists($user->avatar_path), 404);

        return Storage::disk('public')->response($user->avatar_path, null, [
            'Cache-Control' => 'public, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
