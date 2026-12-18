<x-layouts.tutor title="Mentor profile">
    @if($profile)
        <section class="rounded-2xl border border-line bg-white p-5 sm:p-7">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-xl font-bold text-ink">{{ auth()->user()->name }}</h2>
                <x-status-pill :status="$profile->verification_status" />
            </div>
            @if($profile->headline)
                <p class="mt-3 text-muted">{{ $profile->headline }}</p>
            @endif
            @if($profile->about)
                <p class="mt-3 whitespace-pre-line text-sm leading-6 text-muted">{{ $profile->about }}</p>
            @endif
            <h3 class="mt-6 font-bold text-ink">Subjects</h3>
            @forelse($profile->subjects as $subject)
                <p class="mt-2 text-sm text-muted">{{ $subject->name }}</p>
            @empty
                <p class="mt-2 text-sm text-muted">No subjects added yet.</p>
            @endforelse
            <h3 class="mt-6 font-bold text-ink">Session fees</h3>
            @forelse($profile->rates as $rate)
                <p class="mt-2 text-sm text-muted">{{ $rate->duration_minutes }} minutes · ₹{{ $rate->fee_inr }}</p>
            @empty
                <p class="mt-2 text-sm text-muted">No session fees added yet.</p>
            @endforelse
            @if($profile->fee_home_monthly !== null)
                <p class="mt-2 text-sm text-muted">Home tuition · ₹{{ $profile->fee_home_monthly }} per month</p>
            @endif
        </section>
    @else
        <x-empty-state title="No mentor profile yet" description="Your profile details will appear here when they are available." />
    @endif
</x-layouts.tutor>
