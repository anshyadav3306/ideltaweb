<x-layouts.auth title="Create account">
    <section class="w-full max-w-2xl rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-8">
        <p class="text-sm font-semibold text-brand-700">Get started with iDelta</p><h1 class="mt-2 text-3xl font-extrabold text-ink">Choose your account</h1>
        <p class="mt-2 text-sm leading-6 text-muted">Select the account that matches how you’ll use iDelta.</p>
        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <a href="{{ route('register.student') }}" class="rounded-2xl border border-line p-5 hover:border-brand-300 hover:bg-brand-50 focus-visible:outline-brand-600"><h2 class="font-bold text-ink">Student</h2><p class="mt-2 text-sm text-muted">Find a mentor or send a tuition request.</p><span class="mt-4 inline-flex min-h-11 items-center rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white">Register as a student</span></a>
            <a href="{{ route('register.mentor') }}" class="rounded-2xl border border-line p-5 hover:border-brand-300 hover:bg-brand-50 focus-visible:outline-brand-600"><h2 class="font-bold text-ink">Mentor</h2><p class="mt-2 text-sm text-muted">Apply to offer tutoring through iDelta.</p><span class="mt-4 inline-flex min-h-11 items-center rounded-xl border border-brand-600 px-4 text-sm font-semibold text-brand-700">Register as a mentor</span></a>
        </div>
        <p class="mt-6 text-sm text-muted">Already registered? <a class="font-semibold text-brand-700 hover:underline" href="{{ route('login') }}">Log in</a></p>
    </section>
</x-layouts.auth>
