<x-layouts.student title="Bookmarks">
    <div class="mb-6"><h2 class="text-2xl font-extrabold text-ink">Bookmarks</h2><p class="mt-1 text-sm text-muted">Mentors you saved for later.</p></div>
    @if($mentors->isEmpty())
        <x-empty-state title="No saved mentors" description="Save an approved mentor from the tutor directory to find them here." action="Find a mentor" :href="route('tutors')" />
    @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach($mentors as $mentor)
                <article class="rounded-2xl border border-line bg-white p-5">
                    <div class="flex items-center gap-3"><x-avatar :name="$mentor->user->name" :photo="$mentor->user->avatar_path" :user-id="$mentor->user->id" :live="$mentor->is_live" /><div><h3 class="flex flex-wrap items-center gap-2 font-bold text-ink"><x-mentor-live-badge :live="$mentor->is_live" />{{ $mentor->user->name }}</h3><p class="text-sm text-muted">{{ $mentor->headline }}</p></div></div>
                    @if($mentor->subjects->isNotEmpty())<p class="mt-4 text-sm text-muted">{{ $mentor->subjects->pluck('name')->unique()->join(', ') }}</p>@endif
                    <p class="mt-3 text-sm font-semibold text-ink">@if($mentor->rates->isNotEmpty())From ₹{{ number_format($mentor->rates->min('fee_inr')) }}@elseif($mentor->fee_home_monthly)₹{{ number_format($mentor->fee_home_monthly) }} / month @else Fee set by mentor @endif</p>
                    <div class="mt-4 flex flex-wrap gap-2"><a href="{{ route('mentors.show', $mentor->slug) }}" class="inline-flex min-h-11 items-center rounded-xl border border-brand-600 px-4 text-sm font-semibold text-brand-700 hover:bg-brand-50">View profile</a>@if($mentor->is_live && in_array('online', $mentor->modes ?? [], true))<a href="{{ route('mentors.start-session', $mentor->slug) }}" class="inline-flex min-h-11 items-center rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Start Session</a><a href="{{ route('mentors.book-session', $mentor->slug) }}" class="inline-flex min-h-11 items-center rounded-xl border border-brand-600 px-4 text-sm font-semibold text-brand-700 hover:bg-brand-50">Book Session</a>@else<a href="{{ route('request.create', ['type' => 'general', 'tutor' => $mentor->slug]) }}" class="inline-flex min-h-11 items-center rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Request this mentor</a>@endif<form method="POST" action="{{ route('student.bookmarks.destroy', $mentor) }}">@csrf @method('DELETE')<button class="min-h-11 rounded-xl border border-brand-600 px-4 text-sm font-semibold text-brand-700 hover:bg-brand-50">Remove</button></form></div>
                </article>
            @endforeach
        </div>
        <div class="mt-5">{{ $mentors->links() }}</div>
    @endif
</x-layouts.student>
