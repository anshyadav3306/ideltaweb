<x-layouts.tutor title="Account settings">
    <div class="mb-6"><h2 class="text-2xl font-extrabold text-ink">Account settings</h2><p class="mt-1 text-sm text-muted">Update your sign-in details and notification choices.</p></div>
    @if($errors->any())<div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">{{ $errors->first() }}</div>@endif

    <div class="max-w-3xl space-y-5">
        <form method="POST" action="{{ route('tutor.account.photo.update') }}" enctype="multipart/form-data" class="space-y-4 rounded-2xl border border-line bg-white p-5 sm:p-7">@csrf @method('PATCH')
            <div class="flex flex-wrap items-center gap-4"><x-avatar :name="$mentor->name" :photo="$mentor->avatar_path" :user-id="$mentor->id" size="h-16 w-16"/><div class="min-w-0 flex-1"><label for="avatar" class="mb-1 block text-sm font-semibold text-ink">Profile photo</label><input id="avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="block min-h-11 w-full rounded-xl border border-line p-2 text-sm">@error('avatar')<p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror<p class="mt-1 text-xs text-muted">JPG, PNG or WebP, up to 2 MB.</p></div>
                @if($mentor->avatar_path)<label class="flex min-h-11 items-center gap-2 text-sm text-ink"><input type="checkbox" name="remove_avatar" value="1" class="size-4 rounded border-line text-brand-600">Remove current photo</label>@endif
                <button class="min-h-11 rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Save photo</button>
            </div>
        </form>
        <form method="POST" action="{{ route('tutor.account.update') }}" class="space-y-4 rounded-2xl border border-line bg-white p-5 sm:p-7">@csrf @method('PATCH')
            <div><h3 class="text-lg font-bold text-ink">Personal details</h3><p class="mt-1 text-sm text-muted">Changing your email address sends a new verification link.</p></div>
            <div><label for="name" class="mb-1 block text-sm font-semibold text-ink">Full name</label><input id="name" name="name" required maxlength="255" autocomplete="name" value="{{ old('name', $mentor->name) }}" class="min-h-11 w-full rounded-xl border border-line px-3">@error('name')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
            <div><label for="email" class="mb-1 block text-sm font-semibold text-ink">Email address</label><input id="email" type="email" name="email" required autocomplete="email" value="{{ old('email', $mentor->email) }}" class="min-h-11 w-full rounded-xl border border-line px-3">@error('email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
            <div><label for="phone" class="mb-1 block text-sm font-semibold text-ink">Phone number</label><input id="phone" name="phone" maxlength="20" autocomplete="tel" value="{{ old('phone', $mentor->phone) }}" class="min-h-11 w-full rounded-xl border border-line px-3">@error('phone')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
            <button class="min-h-11 rounded-xl bg-brand-600 px-5 text-sm font-semibold text-white hover:bg-brand-700">Save personal details</button>
        </form>

        <form method="POST" action="{{ route('tutor.account.password') }}" class="space-y-4 rounded-2xl border border-line bg-white p-5 sm:p-7">@csrf @method('PATCH')
            <div><h3 class="text-lg font-bold text-ink">Change password</h3><p class="mt-1 text-sm text-muted">Use a strong password with at least 12 characters.</p></div>
            <div><label for="current_password" class="mb-1 block text-sm font-semibold text-ink">Current password</label><input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="min-h-11 w-full rounded-xl border border-line px-3">@error('current_password')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
            <div><label for="password" class="mb-1 block text-sm font-semibold text-ink">New password</label><input id="password" type="password" name="password" required autocomplete="new-password" class="min-h-11 w-full rounded-xl border border-line px-3">@error('password')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
            <div><label for="password_confirmation" class="mb-1 block text-sm font-semibold text-ink">Confirm new password</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="min-h-11 w-full rounded-xl border border-line px-3"></div>
            <button class="min-h-11 rounded-xl bg-brand-600 px-5 text-sm font-semibold text-white hover:bg-brand-700">Update password</button>
        </form>

        <form method="POST" action="{{ route('tutor.account.notifications') }}" class="space-y-4 rounded-2xl border border-line bg-white p-5 sm:p-7">@csrf @method('PATCH')
            <div><h3 class="text-lg font-bold text-ink">Email notifications</h3><p class="mt-1 text-sm text-muted">Choose which updates can also be sent by email. In-app notifications remain on.</p></div>
            @foreach($emailEvents as $key => $label)<label class="flex min-h-11 items-center gap-3 text-sm font-medium text-ink"><input type="checkbox" name="email_preferences[{{ $key }}]" value="1" @checked(old('email_preferences.'.$key, $emailPreferences[$key] ?? true)) class="h-4 w-4 rounded border-line text-brand-600 focus:ring-brand-600">{{ $label }}</label>@endforeach
            <button class="min-h-11 rounded-xl bg-brand-600 px-5 text-sm font-semibold text-white hover:bg-brand-700">Save email preferences</button>
        </form>
    </div>
</x-layouts.tutor>
