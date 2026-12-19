<x-layouts.tutor title="Mentor dashboard">
    @if(session('status'))
        <p role="status" class="mb-4 rounded-xl bg-brand-100 p-3 text-sm font-semibold text-brand-800">
            {{ session('status') }}
        </p>
    @endif
    <section class="rounded-2xl bg-[#2A0F63] p-5 text-white sm:p-7">
        <p class="text-sm font-semibold text-[#EDE5FF]">Mentor workspace</p>
        <h2 class="mt-2 break-words text-2xl font-extrabold sm:text-3xl">Welcome, {{ auth()->user()->name }}</h2>
        <p class="mt-2 max-w-xl text-sm leading-6 text-[#EDE5FF]">Manage your student requests, upcoming sessions and profile here.</p>
    </section>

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
            @include('panels.tutor.partials.sessions-list', ['sessions' => $upcomingSessions])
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
