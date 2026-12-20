<x-layouts.auth title="Mentor registration">
    <section class="w-full max-w-2xl rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-8">
        <a href="{{ route('register') }}" class="text-sm font-semibold text-brand-700 hover:underline">← Choose account type</a>
        <h1 class="mt-3 text-3xl font-extrabold text-ink">Mentor registration</h1><p class="mt-2 text-sm text-muted">Create an account to begin the mentor application.</p>
        @if($errors->any())<div role="alert" class="mt-5 rounded-xl border border-[#E7C4CA] bg-[#FDF3F4] p-3 text-sm text-[#76202B]">Please review the highlighted fields and try again.</div>@endif
        <form method="POST" action="{{ route('register.mentor.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-4 sm:grid-cols-2">@csrf
            <x-form-field name="name" label="Full name" autocomplete="name" required />
            <x-form-field name="phone" label="Phone number" type="tel" autocomplete="tel" required />
            <div class="sm:col-span-2"><x-form-field name="email" label="Email address" type="email" autocomplete="email" required /></div>
            <div class="sm:col-span-2">
                <label for="mentor-avatar" class="mb-1.5 block text-sm font-semibold text-ink">Profile photo <span class="font-normal text-muted">(optional)</span></label>
                <input id="mentor-avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" class="min-h-11 w-full rounded-xl border border-line bg-white p-2 text-sm text-ink file:mr-3 file:rounded-lg file:border-0 file:bg-brand-100 file:px-3 file:py-2 file:font-semibold file:text-brand-800">
                <p class="mt-1 text-xs text-muted">Choose a JPG, PNG or WebP image up to 2 MB. You can change it later in account settings.</p>
                @error('avatar')<p role="alert" class="mt-1 text-sm text-brand-800">{{ $message }}</p>@enderror
            </div>
            <div><x-form-field name="password" label="Password" type="password" autocomplete="new-password" required minlength="12" help="Use at least 12 characters." /></div>
            <div><x-form-field name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" required minlength="12" /></div>
            <button class="sm:col-span-2 min-h-12 rounded-xl bg-brand-600 px-5 font-bold text-white hover:bg-brand-700">Create mentor account</button>
        </form>
        <p class="mt-5 text-sm text-muted">Already registered? <a class="font-semibold text-brand-700 hover:underline" href="{{ route('login') }}">Log in</a></p>
    </section>
</x-layouts.auth>
