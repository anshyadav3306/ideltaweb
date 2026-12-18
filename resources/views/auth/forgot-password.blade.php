<x-layouts.auth title="Reset password">
    <section class="w-full max-w-md rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-8">
        <h1 class="text-3xl font-extrabold text-ink">Forgot your password?</h1><p class="mt-2 text-sm leading-6 text-muted">Enter your email and we’ll send a password reset link if an account matches.</p>
        @if(session('status'))<p role="status" class="mt-5 rounded-xl bg-brand-50 p-3 text-sm font-medium text-brand-800">{{ session('status') }}</p>@endif
        @if($errors->any())<div role="alert" class="mt-5 rounded-xl border border-[#E7C4CA] bg-[#FDF3F4] p-3 text-sm text-[#76202B]">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">@csrf<x-form-field name="email" label="Email address" type="email" autocomplete="email" required /><button class="min-h-12 w-full rounded-xl bg-brand-600 px-5 font-bold text-white hover:bg-brand-700">Send reset link</button></form>
        <a href="{{ route('login') }}" class="mt-5 inline-block text-sm font-semibold text-brand-700 hover:underline">Return to log in</a>
    </section>
</x-layouts.auth>
