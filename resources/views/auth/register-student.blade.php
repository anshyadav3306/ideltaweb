<x-layouts.auth title="Student registration">
    <section class="w-full max-w-2xl rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-8" x-data="{ dob: @js(old('date_of_birth', '')), isMinor() { if (!this.dob) return false; const today = new Date(); const birth = new Date(this.dob + 'T00:00:00'); let age = today.getFullYear() - birth.getFullYear(); const beforeBirthday = today.getMonth() < birth.getMonth() || (today.getMonth() === birth.getMonth() && today.getDate() < birth.getDate()); return age - (beforeBirthday ? 1 : 0) < 18; } }">
        <a href="{{ route('register') }}" class="text-sm font-semibold text-brand-700 hover:underline">← Choose account type</a>
        <h1 class="mt-3 text-3xl font-extrabold text-ink">Student registration</h1><p class="mt-2 text-sm text-muted">Create your student account.</p>
        @if($errors->any())<div role="alert" class="mt-5 rounded-xl border border-brand-200 bg-brand-50 p-3 text-sm font-medium text-brand-800">Please review the highlighted fields and try again.</div>@endif
        <form method="POST" action="{{ route('register.student.store') }}" class="mt-6 grid gap-4 sm:grid-cols-2">@csrf
            <x-form-field name="name" label="Full name" autocomplete="name" required />
            <x-form-field name="phone" label="Phone number" type="tel" autocomplete="tel" required />
            <div class="sm:col-span-2"><x-form-field name="email" label="Email address" type="email" autocomplete="email" required /></div>
            <div><x-form-field name="password" label="Password" type="password" autocomplete="new-password" required minlength="12" help="Use at least 12 characters." /></div>
            <div><x-form-field name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" required minlength="12" /></div>
            <div class="sm:col-span-2 space-y-1.5"><label for="date_of_birth" class="block text-sm font-semibold text-ink">Date of birth</label><input id="date_of_birth" name="date_of_birth" type="date" required max="{{ now()->toDateString() }}" x-model="dob" @if($errors->has('date_of_birth')) aria-invalid="true" aria-describedby="date_of_birth-error" @endif class="min-h-11 w-full rounded-xl border border-line bg-white px-3.5 py-2.5 text-sm text-ink focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-100">@error('date_of_birth')<p id="date_of_birth-error" role="alert" class="text-sm font-medium text-brand-800">{{ $message }}</p>@enderror</div>
            <div x-cloak x-show="isMinor()" x-transition class="sm:col-span-2 rounded-2xl border border-brand-200 bg-brand-50 p-4">
                <h2 class="font-bold text-ink">Parent or guardian details</h2><p class="mt-1 text-sm text-muted">Required for students under 18.</p>
                <div class="mt-4 grid gap-4 sm:grid-cols-2"><x-form-field name="parent_name" label="Parent or guardian name" autocomplete="name" ::required="isMinor()" /><x-form-field name="parent_phone" label="Parent or guardian phone" type="tel" autocomplete="tel" ::required="isMinor()" /></div>
                <label class="mt-4 flex min-h-11 items-start gap-3 text-sm leading-6 text-ink"><input type="checkbox" name="parent_consent" value="1" :required="isMinor()" @checked(old('parent_consent')) class="mt-1 h-4 w-4 rounded border-line text-brand-600 focus:ring-brand-600"><span>I confirm that my parent or guardian consents to this student account and its learning requests.</span></label>
                @error('parent_consent')<p role="alert" class="mt-1 text-sm font-medium text-brand-800">{{ $message }}</p>@enderror
            </div>
            <button class="sm:col-span-2 min-h-12 rounded-xl bg-brand-600 px-5 font-bold text-white hover:bg-brand-700">Create student account</button>
        </form>
        <p class="mt-5 text-sm text-muted">Already registered? <a class="font-semibold text-brand-700 hover:underline" href="{{ route('login') }}">Log in</a></p>
    </section>
</x-layouts.auth>
