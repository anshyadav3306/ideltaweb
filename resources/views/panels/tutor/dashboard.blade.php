<x-layouts.tutor title="Mentor dashboard">
    <section class="rounded-2xl bg-[#2A0F63] p-5 text-white sm:p-7">
        <p class="text-sm font-semibold text-[#EDE5FF]">Mentor workspace</p>
        <h2 class="mt-2 break-words text-2xl font-extrabold sm:text-3xl">Welcome, {{ auth()->user()->name }}</h2>
        <p class="mt-2 max-w-xl text-sm leading-6 text-[#EDE5FF]">Manage your student requests, upcoming sessions and profile here.</p>
    </section>

    @if(!$documentsVerified)
        <section role="status" class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#A7E1C2] bg-[#E7F7EE] p-4">
            <div><h2 class="font-bold text-[#116B3A]">Get iDelta Verified</h2><p class="mt-1 text-sm text-[#245A3D]">Upload your identity and qualification documents. Our team will review them and add your verified badge after approval.</p></div>
            <a href="{{ route('tutor.profile') }}#verification-documents" class="inline-flex min-h-11 items-center rounded-xl bg-[#116B3A] px-4 text-sm font-semibold text-white hover:bg-[#0D5630]">Upload documents</a>
        </section>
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
