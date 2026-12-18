<x-layouts.auth title="Choose a new password">
    <section class="w-full max-w-md rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-8">
        <h1 class="text-3xl font-extrabold text-ink">Choose a new password</h1>
        @if($errors->any())<div role="alert" class="mt-5 rounded-xl border border-[#E7C4CA] bg-[#FDF3F4] p-3 text-sm text-[#76202B]">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">@csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <x-form-field name="email" label="Email address" type="email" autocomplete="email" required />
            <x-form-field name="password" label="New password" type="password" autocomplete="new-password" required minlength="12" />
            <x-form-field name="password_confirmation" label="Confirm new password" type="password" autocomplete="new-password" required minlength="12" />
            <button class="min-h-12 w-full rounded-xl bg-brand-600 px-5 font-bold text-white hover:bg-brand-700">Reset password</button>
        </form>
    </section>
</x-layouts.auth>
