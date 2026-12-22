<x-layouts.auth title="Email verified">
    <section class="w-full max-w-lg rounded-3xl border border-line bg-white p-6 text-center shadow-sm sm:p-8">
        <div class="mx-auto flex size-14 items-center justify-center rounded-full bg-green-50 text-green-700" aria-hidden="true">
            <svg viewBox="0 0 24 24" class="size-7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6" /></svg>
        </div>
        <h1 class="mt-5 text-2xl font-extrabold text-ink">Email verified successfully</h1>
        <p class="mt-2 text-sm leading-6 text-muted">Your email address is verified. You can now sign in to iDelta.</p>
        <dl class="mt-6 rounded-2xl bg-brand-50 p-4 text-left">
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-muted">Verified email</dt><dd class="mt-1 break-all font-semibold text-ink">{{ $email }}</dd></div>
            <div class="mt-3"><dt class="text-xs font-semibold uppercase tracking-wide text-muted">Verified at</dt><dd class="mt-1 font-semibold text-ink">{{ $verifiedAt?->timezone(config('app.timezone'))->format('j M Y · g:i A') }}</dd></div>
        </dl>
        <a href="{{ route('login') }}" class="mt-6 inline-flex min-h-12 w-full items-center justify-center rounded-xl bg-brand-600 px-5 font-bold text-white hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">Continue to login</a>
    </section>
</x-layouts.auth>
