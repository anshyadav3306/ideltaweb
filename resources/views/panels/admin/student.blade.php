<x-layouts.admin title="Student account">
    <div class="mx-auto max-w-5xl space-y-6">
        <a href="{{ route('admin.students') }}" class="text-sm font-semibold text-brand-700 hover:underline">← All students</a>
        <section class="rounded-2xl border border-line bg-white p-5 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-4"><div class="flex items-center gap-3"><x-avatar :name="$user->name" :photo="$user->avatar_path" :user-id="$user->id" size="h-12 w-12"/><div><h2 class="text-2xl font-extrabold text-ink">{{ $user->name }}</h2><p class="mt-1 break-all text-sm text-muted">{{ $user->email }}</p></div></div><x-status-pill :status="$user->status"/></div>
            <dl class="mt-6 grid gap-4 border-t border-line pt-5 text-sm sm:grid-cols-2 lg:grid-cols-3">
                <div><dt class="text-muted">Phone</dt><dd class="mt-1 font-semibold text-ink">{{ $user->phone ?: 'Not provided' }}</dd></div>
                <div><dt class="text-muted">Email verification</dt><dd class="mt-1 font-semibold text-ink">{{ $user->hasVerifiedEmail() ? 'Verified' : 'Not verified' }}</dd></div>
                <div><dt class="text-muted">Joined</dt><dd class="mt-1 font-semibold text-ink">{{ $user->created_at?->timezone(config('app.timezone'))->format('j M Y, g:i A') }}</dd></div>
                <div><dt class="text-muted">Class or level</dt><dd class="mt-1 font-semibold text-ink">{{ $user->studentProfile?->classLevel?->name ?: 'Not specified' }}</dd></div>
                <div><dt class="text-muted">Board</dt><dd class="mt-1 font-semibold text-ink">{{ $user->studentProfile?->board?->name ?: 'Not specified' }}</dd></div>
                <div><dt class="text-muted">Area</dt><dd class="mt-1 font-semibold text-ink">{{ $user->studentProfile?->locality?->name ?: 'Not specified' }}</dd></div>
                @if($user->studentProfile?->parent_name)<div><dt class="text-muted">Parent or guardian</dt><dd class="mt-1 font-semibold text-ink">{{ $user->studentProfile->parent_name }} · {{ $user->studentProfile->parent_phone }}</dd></div>@endif
            </dl>
            @if(auth()->user()->role?->value === 'admin')<form method="POST" action="{{ route('admin.accounts.status', $user) }}" onsubmit="return confirm('Change this student account status?')" class="mt-6 rounded-xl bg-[#F6F2FF] p-4">
                @csrf
                <input type="hidden" name="status" value="{{ $user->status === 'active' ? 'suspended' : 'active' }}">
                <p class="text-sm text-muted">Suspending an account prevents sign-in and ends any existing panel session. Reactivating restores sign-in access.</p>
                @if($user->status === 'active')<label for="account-reason" class="mt-3 block text-sm font-semibold text-ink">Reason (optional)</label><input id="account-reason" name="reason" maxlength="500" class="mt-1 min-h-11 w-full rounded-xl border border-line px-3 text-sm" placeholder="Internal account note">@endif
                <button class="mt-3 min-h-11 rounded-xl {{ $user->status === 'active' ? 'bg-[#2A0F63] text-white' : 'border border-brand-600 text-brand-700' }} px-4 text-sm font-semibold hover:opacity-90">{{ $user->status === 'active' ? 'Suspend account' : 'Reactivate account' }}</button>
            </form>@endif
        </section>

        <section class="rounded-2xl border border-line bg-white p-5 sm:p-6"><h3 class="text-lg font-bold text-ink">Recent requests</h3><div class="mt-3 divide-y divide-line">@forelse($requests as $request)<a href="{{ route('admin.requests.show', $request) }}" class="flex flex-wrap items-center justify-between gap-3 py-3"><span><span class="block font-semibold text-ink">{{ $request->subject?->name ?? 'Request' }}</span><span class="text-sm text-muted">{{ $request->tutor?->user?->name ?? 'No mentor assigned' }} · {{ $request->created_at?->timezone(config('app.timezone'))->format('j M Y') }}</span></span><x-status-pill :status="$request->status"/></a>@empty<p class="py-4 text-sm text-muted">No requests yet.</p>@endforelse</div></section>

        <section class="rounded-2xl border border-line bg-white p-5 sm:p-6"><h3 class="text-lg font-bold text-ink">Sessions</h3><div class="mt-3 divide-y divide-line">@forelse($sessions as $session)<a href="{{ route('admin.sessions.show', $session) }}" class="flex flex-wrap items-center justify-between gap-3 py-3"><span><span class="block font-semibold text-ink">{{ $session->tutor?->user?->name ?? 'Mentor' }}</span><span class="text-sm text-muted">{{ $session->starts_at?->timezone(config('app.timezone'))->format('j M Y · g:i A') ?? 'Not scheduled' }}</span></span><x-status-pill :status="$session->status"/></a>@empty<p class="py-4 text-sm text-muted">No sessions yet.</p>@endforelse</div></section>
    </div>
</x-layouts.admin>
