@extends('layouts.public')
@section('title', 'Find Mentors in Navi Mumbai – iDelta')

@section('content')
<section class="bg-[#F6F2FF] py-8 sm:py-12">
    <div class="mx-auto max-w-5xl px-4 sm:px-6">
        <nav aria-label="Breadcrumb" class="mb-4 text-sm text-muted"><a href="{{ route('home') }}" class="hover:underline">Home</a> / Find a mentor</nav>
        <h1 class="text-3xl font-extrabold text-ink sm:text-4xl">Find a Mentor</h1>
        <p class="mt-2 text-muted">Explore approved mentors and book online sessions.</p>
        <div class="mt-5 max-w-3xl"><x-mentor-search :value="$filters['natural'] ?? ''" /></div>
        <p class="mt-2 text-xs text-muted">Search by subject, board, class, area or budget. A budget without a time period uses online session fees.</p>
        @if(!empty($filters['natural']))
            <div class="mt-4 rounded-xl border border-line bg-white p-3 text-sm text-muted" role="status">
                @if($interpretation['details'])
                    <span class="font-semibold text-ink">Searching for</span> {{ implode(' · ', $interpretation['details']) }}
                @else
                    No search details were recognized. Try a subject, board or class.
                @endif
                <a href="{{ route('tutors') }}" class="ml-2 font-semibold text-brand-700 underline">Clear</a>
            </div>
        @endif
    </div>
</section>

<section class="mx-auto max-w-5xl px-4 py-8 sm:px-6" aria-labelledby="directory-heading">
    <form method="GET" action="{{ route('tutors') }}" x-data="{}" @change="if ($event.target.tagName === 'SELECT') $event.target.form.requestSubmit()" class="mb-6 rounded-2xl border border-line bg-white p-4 shadow-sm">
        <h2 class="mb-3 text-sm font-bold text-ink">Filter mentors</h2>
        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap">
            @foreach([
                'subject' => ['Category', $subjects],
                'board' => ['Board', $boards],
                'class' => ['Class', $classes],
                'stream' => ['Stream', $streams],
                'locality' => ['Area', $localities],
            ] as $key => [$label, $items])
                <label class="sr-only" for="filter-{{ $key }}">{{ $label }}</label>
                <select id="filter-{{ $key }}" name="{{ $key }}" @class(['col-span-2 min-h-11 w-full min-w-0 rounded-full border border-line bg-white px-3 text-sm font-semibold text-ink focus:ring-2 focus:ring-brand-100 sm:col-span-1 sm:min-h-10 sm:w-auto sm:max-w-full' => in_array($key, ['subject', 'locality'], true), 'min-h-11 w-full min-w-0 rounded-full border border-line bg-white px-3 text-sm font-semibold text-ink focus:ring-2 focus:ring-brand-100 sm:min-h-10 sm:w-auto sm:max-w-full' => ! in_array($key, ['subject', 'locality'], true)])>
                    <option value="">{{ $label }}</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}" @selected((string) ($filters[$key] ?? '') === (string) $item->id)>{{ $item->name }}</option>
                    @endforeach
                </select>
            @endforeach
            <label class="sr-only" for="filter-language">Language</label>
            <select id="filter-language" name="language" class="min-h-11 w-full min-w-0 rounded-full border border-line bg-white px-3 text-sm font-semibold text-ink sm:min-h-10 sm:w-auto">
                <option value="">{{ $languages->isEmpty() ? 'No languages listed yet' : 'Language' }}</option>
                @foreach($languages as $language)<option value="{{ $language }}" @selected(($filters['language'] ?? '') === $language)>{{ str($language)->title() }}</option>@endforeach
            </select>
            <label class="sr-only" for="filter-mode">Teaching mode</label>
            <select id="filter-mode" name="mode" class="min-h-11 w-full min-w-0 rounded-full border border-line bg-white px-3 text-sm font-semibold text-ink sm:min-h-10 sm:w-auto">
                <option value="">Mode</option>
                <option value="online" @selected(($filters['mode'] ?? '') === 'online')>Online</option>
                <option value="home" @selected(($filters['mode'] ?? '') === 'home')>Home tuition</option>
            </select>
            <label class="sr-only" for="filter-budget">Maximum rupees per minute</label>
            <input id="filter-budget" name="max_rate" type="number" min="1" max="16000" step="0.01" value="{{ $filters['max_rate'] ?? '' }}" placeholder="Budget ₹/min" class="min-h-11 w-full min-w-0 rounded-full border border-line px-3 text-sm text-ink sm:min-h-10 sm:w-36">
            <label class="sr-only" for="filter-experience">Minimum years of experience</label>
            <input id="filter-experience" name="experience" type="number" min="0" max="60" value="{{ $filters['experience'] ?? '' }}" placeholder="Experience" class="min-h-11 w-full min-w-0 rounded-full border border-line px-3 text-sm text-ink sm:min-h-10 sm:w-32">
        </div>
        <div class="mt-3 grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">
            <label for="directory-query" class="sr-only">Search mentor profiles</label>
            <input id="directory-query" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Search profiles or areas" class="col-span-2 min-h-11 w-full min-w-0 rounded-full border border-line px-3 text-sm sm:min-h-10 sm:w-auto sm:flex-1">
            <button class="min-h-11 w-full rounded-full bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700 sm:min-h-10 sm:w-auto">Apply filters</button>
            <a href="{{ route('tutors') }}" class="inline-flex min-h-11 w-full items-center justify-center rounded-full border border-line px-4 text-sm font-semibold text-brand-700 sm:min-h-10 sm:w-auto">Clear</a>
        </div>
    </form>

    <h2 id="directory-heading" class="mb-4 text-xl font-bold text-ink">Available mentor profiles</h2>
    @if($tutors->isEmpty())
        <div class="rounded-2xl border border-line bg-white p-6 text-center">
            <h3 class="font-bold text-ink">No matching mentors yet</h3>
            <p class="mt-2 text-sm text-muted">Try another search or change your filters.</p>
            <a href="{{ route('tutors') }}" class="mt-4 inline-flex min-h-10 items-center rounded-full border border-line px-4 text-sm font-semibold text-brand-700">Clear filters</a>
        </div>
    @else
        <div class="divide-y divide-line overflow-hidden rounded-2xl border border-line bg-white">
            @foreach($tutors as $tutor)
                @php($minuteRate = $tutor->listedMinuteRate())
                <article class="flex flex-wrap gap-4 p-4 sm:flex-nowrap sm:gap-5 sm:p-6">
                    <div class="flex w-16 shrink-0 flex-col items-center gap-2">
                        <x-avatar :name="$tutor->user->name" :photo="$tutor->user->avatar_path" :user-id="$tutor->user->id" :live="$tutor->is_live" size="h-16 w-16" />
                        @if($tutor->experience_years > 0)
                            <span class="text-center text-xs text-muted">{{ $tutor->experience_years }} yrs</span>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="flex flex-wrap items-center gap-2 text-base font-bold text-ink"><x-mentor-live-badge :live="$tutor->is_live" /><a href="{{ route('mentors.show', $tutor->slug) }}" class="hover:text-brand-700 hover:underline">{{ $tutor->user->name }}</a>@if($tutor->documents->whereIn('type', ['identity_document', 'qualification_document'])->where('status', 'approved')->pluck('type')->unique()->count() === 2)<span class="inline-flex items-center gap-1 rounded-full border border-[#A7E1C2] bg-[#E7F7EE] px-2.5 py-1 text-xs font-bold text-[#116B3A]"><svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.415l-7.25 7.25a1 1 0 01-1.415-1.415l2.542 2.543 6.542-6.543a1 1 0 011.416 0z" clip-rule="evenodd"/></svg>iDelta Verified</span>@endif</h3>
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            @foreach($tutor->subjects->unique(fn ($subject) => $subject->id.'-'.$subject->pivot->board_id)->take(5) as $subject)
                                <span class="rounded-full border border-brand-100 bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700">
                                    {{ $subject->name }}{{ $boards->firstWhere('id', $subject->pivot->board_id)?->name ? ' · '.$boards->firstWhere('id', $subject->pivot->board_id)->name : '' }}
                                </span>
                            @endforeach
                        </div>
                        @if($tutor->languages)
                            <p class="mt-2 text-xs text-muted">{{ collect($tutor->languages)->map(fn ($language) => str($language)->title())->join(', ') }}</p>
                        @endif
                        @if($tutor->modes)
                            <p class="mt-2 text-xs text-muted">{{ collect($tutor->modes)->map(fn ($mode) => $mode === 'home' ? 'Home tuition' : 'Online')->join(' · ') }}</p>
                        @endif
                        @if($tutor->about || $tutor->headline)
                            <p class="mt-2 text-sm leading-6 text-muted">{{ \Illuminate\Support\Str::limit($tutor->about ?: $tutor->headline, 180) }}</p>
                        @endif
                    </div>
                    <div class="flex w-full flex-wrap items-center gap-3 border-t border-line pt-3 sm:w-44 sm:shrink-0 sm:flex-col sm:items-end sm:justify-center sm:border-0 sm:pt-0">
                        @if($minuteRate !== null && in_array('online', $tutor->modes ?? [], true))
                            <div class="sm:text-right">
                                @if($tutor->fee_per_minute === null)<span class="block text-xs text-muted">From</span>@endif
                                <span class="text-xl font-extrabold text-ink">₹{{ rtrim(rtrim(number_format($minuteRate, 2, '.', ''), '0'), '.') }}</span>
                                <span class="text-xs text-muted"> / min</span>
                            </div>
                        @elseif($tutor->fee_home_monthly)
                            <span class="text-sm font-bold text-ink">₹{{ number_format($tutor->fee_home_monthly) }} / month</span>
                        @else
                            <span class="text-xs text-muted">Fee not listed</span>
                        @endif
                        @if(in_array('online', $tutor->modes ?? [], true))
                            @if($tutor->is_live)
                                <a href="{{ route('mentors.start-session', $tutor->slug) }}" class="inline-flex min-h-10 w-full items-center justify-center rounded-full bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">Start Session</a>
                                <a href="{{ route('mentors.book-session', $tutor->slug) }}" class="inline-flex min-h-10 w-full items-center justify-center rounded-full border border-brand-600 px-4 text-sm font-semibold text-brand-700 hover:bg-brand-50">Book Session</a>
                            @else
                                <a href="{{ route('mentors.book-session', $tutor->slug) }}" class="inline-flex min-h-10 items-center justify-center rounded-full bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">Book Session</a>
                            @endif
                        @else
                            <a href="{{ route('request.create', ['type' => 'home_tuition', 'tutor' => $tutor->slug]) }}" class="inline-flex min-h-10 items-center rounded-full border border-brand-600 px-4 text-sm font-semibold text-brand-700">Request tuition</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-6">{{ $tutors->links() }}</div>
    @endif
</section>
@endsection
