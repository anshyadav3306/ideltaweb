<x-layouts.auth title="Log in">
    <section class="w-full max-w-md rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-8">
        <p class="text-sm font-semibold text-brand-700">Student · Mentor · Admin</p>
        <h1 class="mt-2 text-3xl font-extrabold text-ink">Welcome back</h1>
        <p class="mt-2 text-sm leading-6 text-muted">Log in to continue to your iDelta dashboard.</p>
        @if(str_contains((string) session('url.intended'), '/email/verify/'))
            <p role="status" aria-live="polite" class="mt-5 rounded-xl bg-brand-50 p-3 text-sm font-medium text-brand-800">Sign in with the account you registered to finish verifying your email. You’ll see a confirmation after verification.</p>
        @endif
        @if($errors->any())<div role="alert" class="mt-5 rounded-xl border border-brand-200 bg-brand-50 p-3 text-sm font-medium text-brand-800">{{ $errors->first() }}</div>@endif
        @if(session('status'))<p role="status" class="mt-5 rounded-xl bg-brand-50 p-3 text-sm font-medium text-brand-800">{{ session('status') }}</p>@endif
        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">@csrf
            <x-form-field name="email" label="Email address" type="email" autocomplete="username" required />
            <x-form-field name="password" label="Password" type="password" autocomplete="current-password" required />
            <label class="flex min-h-11 items-center gap-2 text-sm text-ink"><input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-line text-brand-600 focus:ring-brand-600"> Keep me signed in</label>
            <button class="min-h-12 w-full rounded-xl bg-brand-600 px-5 font-bold text-white hover:bg-brand-700">Log in</button>
        </form>
        <div class="mt-5 flex flex-wrap justify-between gap-3 text-sm"><a class="font-semibold text-brand-700 hover:underline" href="{{ route('password.request') }}">Forgot password?</a><a class="font-semibold text-brand-700 hover:underline" href="{{ route('register') }}">Create account</a></div>
    </section>
</x-layouts.auth>
