<x-layouts.auth title="Verify your email">
    <section class="w-full max-w-lg rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-8">
        <h1 class="text-3xl font-extrabold text-ink">Verify your email</h1>
        <p class="mt-3 text-sm leading-6 text-muted">We sent a verification link to <strong class="text-ink">{{ auth()->user()->email }}</strong>. Click the link to verify your account.</p>
        @if(session('status'))<p role="status" class="mt-5 rounded-xl bg-brand-50 p-3 text-sm font-medium text-brand-800">{{ session('status') }}</p>@endif
        @error('verification')<p role="alert" class="mt-5 rounded-xl bg-brand-50 p-3 text-sm font-medium text-brand-800">{{ $message }}</p>@enderror
        <form method="POST" action="{{ route('verification.send') }}" class="mt-6">@csrf<button class="min-h-12 w-full rounded-xl bg-brand-600 px-5 font-bold text-white hover:bg-brand-700">Resend verification email</button></form>
        <a href="{{ route('verification.continue') }}" class="mt-3 inline-flex min-h-12 w-full items-center justify-center rounded-xl border border-line px-5 text-sm font-bold text-ink hover:bg-brand-50">I’ve verified — continue →</a>
        @if(session()->has('student.pending_enquiry'))<a href="{{ route('request.create') }}" class="mt-3 inline-flex min-h-11 items-center rounded-xl px-4 text-sm font-semibold text-brand-700 hover:bg-brand-50">Return to your saved request</a>@endif
        <form method="POST" action="{{ route('logout') }}" class="mt-3">@csrf<button class="min-h-11 rounded-xl px-4 text-sm font-semibold text-brand-700 hover:bg-brand-50">Log out</button></form>
    </section>
</x-layouts.auth>
