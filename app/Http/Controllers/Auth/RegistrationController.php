<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterStudentRequest;
use App\Http\Requests\Auth\RegisterTutorRequest;
use App\Models\StudentProfile;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function student(RegisterStudentRequest $request)
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data): User {
            $user = new User;
            $user->fill([
                'name' => $data['name'],
                'email' => strtolower($data['email']),
                'phone' => $data['phone'],
                'password' => $data['password'],
            ]);
            $user->forceFill(['role' => UserRole::Student, 'status' => 'active'])->save();

            $minor = now()->parse($data['date_of_birth'])->age < 18;
            $user->studentProfile()->create([
                'date_of_birth' => $data['date_of_birth'],
                'parent_name' => $minor ? $data['parent_name'] : null,
                'parent_phone' => $minor ? $data['parent_phone'] : null,
                'consent_at' => $minor ? now() : null,
            ]);

            return $user;
        });

        Auth::login($user);
        $user->sendEmailVerificationNotification();

        return redirect()->route('verification.notice')->with('status', 'Check your email for a verification link.');
    }

    public function tutor(RegisterTutorRequest $request)
    {
        $data = $request->validated();
        $avatarPath = $request->file('avatar')?->store('avatars/mentors', 'public') ?: null;

        try {
            $user = DB::transaction(function () use ($data, $avatarPath): User {
                $user = new User;
                $user->fill([
                    'name' => $data['name'],
                    'email' => strtolower($data['email']),
                    'phone' => $data['phone'],
                    'password' => $data['password'],
                ]);
                $user->forceFill(['role' => UserRole::Tutor, 'status' => 'active', 'avatar_path' => $avatarPath])->save();

                $user->tutorProfile()->create([
                    'slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(8)),
                    'verification_status' => 'draft',
                ]);

                return $user;
            });
        } catch (\Throwable $exception) {
            if ($avatarPath) Storage::disk('public')->delete($avatarPath);
            throw $exception;
        }

        Auth::login($user);
        $user->sendEmailVerificationNotification();

        return redirect()->route('verification.notice')->with('status', 'Mentor account created. Check your email for a verification link.');
    }
}
