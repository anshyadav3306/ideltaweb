<x-layouts.tutor title="Mentor dashboard">
    <section class="rounded-2xl bg-[#2A0F63] p-5 text-white sm:p-7">
        <p class="text-sm font-semibold text-[#EDE5FF]">Mentor workspace</p>
        <h2 class="mt-2 break-words text-2xl font-extrabold sm:text-3xl">Welcome, {{ auth()->user()->name }}</h2>
        <p class="mt-2 max-w-xl text-sm leading-6 text-[#EDE5FF]">Manage your student requests, upcoming sessions and profile here.</p>
    </section>

    @if(!$documentsVerified)
        <div x-data="{ open: true }" x-init="$nextTick(() => $refs.verifyDialog.showModal())">
            <dialog x-ref="verifyDialog" @click.self="$refs.verifyDialog.close()" @close="open = false" aria-labelledby="verify-dialog-title" style="position: fixed; inset: 0; margin: auto; transform: none; max-height: calc(100dvh - 2rem); width: min(92vw, 30rem);" class="overflow-y-auto rounded-2xl border border-line p-0 text-ink shadow-xl backdrop:bg-[#1B1836]/50">
                <div class="p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div><p class="text-sm font-semibold text-[#116B3A]">Mentor verification</p><h2 id="verify-dialog-title" class="mt-1 text-xl font-extrabold">Get iDelta Verified</h2></div>
                        <button type="button" @click="$refs.verifyDialog.close()" aria-label="Close verification reminder" class="min-h-11 min-w-11 rounded-xl text-xl text-muted hover:bg-brand-50">×</button>
                    </div>
                    <p class="mt-3 text-sm leading-6 text-muted">Upload your identity and qualification documents. Our team will review them, and your green verified badge appears after approval.</p>
                    <div class="mt-5 flex flex-col gap-2">
                        <a href="{{ route('tutor.profile') }}#verification-documents" style="display:flex;min-height:48px;width:100%;align-items:center;justify-content:center;border-radius:12px;background:#116B3A;color:#fff;font-weight:700;text-decoration:none">Upload now</a>
                        <button type="button" @click="$refs.verifyDialog.close()" class="min-h-12 w-full rounded-xl border border-line px-4 text-sm font-semibold text-ink">Not now</button>
                    </div>
                </div>
            </dialog>
        </div>
    @endif

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Pending requests" :value="$pendingCount" />
        <x-stat-card label="Upcoming sessions" :value="$upcomingCount" />
        <x-stat-card label="Completed sessions" :value="$completedCount" />
    </div>

    <section class="mt-6 rounded-2xl border border-line bg-white p-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-ink">Availability today</h2>
                @if($isApproved)
                    <p class="mt-1 text-sm text-muted">
                        {{ $isAvailableToday ? 'Available today' : 'Not marked available today' }}
                    </p>
                @else
                    <p class="mt-1 text-sm text-muted">Availability can be set after your profile is approved.</p>
                @endif
            </div>
            @if($isApproved)
                <form method="POST" action="{{ route('tutor.availability') }}">
                    @csrf
                    <input type="hidden" name="available" value="{{ $isAvailableToday ? 0 : 1 }}">
                    <button class="min-h-11 rounded-xl border border-brand-600 px-4 text-sm font-semibold text-brand-700 hover:bg-brand-50">
                        {{ $isAvailableToday ? 'Clear availability' : 'Mark available today' }}
                    </button>
                </form>
            @endif
        </div>
    </section>

    <section class="mt-4 rounded-2xl border border-line bg-white p-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-ink">Live status</h2>
                <p class="mt-1 flex items-center gap-2 text-sm text-muted">
                    <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $isLive ? '#10b981' : '#cbd5e1' }}" aria-hidden="true"></span>
                    {{ $isLive ? 'You are live and visible to students' : 'You are offline' }}
                </p>
            </div>
            @if($isApproved)
                <form method="POST" action="{{ route('tutor.live-status.update') }}">
                    @csrf
                    <input type="hidden" name="is_live" value="{{ $isLive ? 0 : 1 }}">
                    <button style="background-color: {{ $isLive ? '#334155' : '#059669' }}; color: #fff; min-height: 44px; padding: 0 16px; border-radius: 12px" class="text-sm font-semibold">
                        {{ $isLive ? 'Go offline' : 'Go live' }}
                    </button>
                </form>
            @else
                <p class="text-sm text-muted">You can go live after your profile is approved.</p>
            @endif
        </div>
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="min-w-0 rounded-2xl border border-line bg-white p-5">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-lg font-bold text-ink">Recent requests</h2>
                <a href="{{ route('tutor.requests.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">All requests</a>
            </div>
            @include('panels.tutor.partials.requests-list', ['requests' => $pendingRequests])
        </section>
        <section class="min-w-0 rounded-2xl border border-line bg-white p-5">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-lg font-bold text-ink">Upcoming sessions</h2>
                <a href="{{ route('tutor.sessions') }}" class="text-sm font-semibold text-brand-700 hover:underline">All sessions</a>
            </div>
            @include('panels.tutor.partials.sessions-list', ['sessions' => $upcomingSessions, 'compactCheckIn' => true])
        </section>
    </div>
    <section class="mt-6 rounded-2xl border border-line bg-white p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-ink">Mentor profile</h2>
                <p class="mt-1 text-sm text-muted">Status · {{ $profileStatus }}</p>
                <p class="mt-1 text-sm text-muted">{{ $profileGuidance }}</p>
            </div>
            <a href="{{ route('tutor.profile') }}" class="min-h-11 rounded-xl border border-brand-600 px-4 py-3 text-sm font-semibold text-brand-700 hover:bg-brand-50">Edit profile</a>
        </div>
    </section>
</x-layouts.tutor>
