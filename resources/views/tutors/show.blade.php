@extends('layouts.public')
@section('title', $tutor->user->name.' – Mentor Profile | iDelta')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 sm:py-12">
    <nav aria-label="Breadcrumb" class="mb-6 flex items-center gap-2 text-sm text-[#5F5B7A]"><a href="{{ route('home') }}" class="underline-offset-4 hover:underline">Home</a><span aria-hidden="true">/</span><a href="{{ route('tutors') }}" class="underline-offset-4 hover:underline">Find a mentor</a><span aria-hidden="true">/</span><span class="font-medium text-[#1B1836]">Profile</span></nav>

    <article class="overflow-hidden rounded-3xl border border-[#E6E1F2] bg-white shadow-sm">
        <header class="bg-[#F6F2FF] p-5 sm:p-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                <div class="flex items-start gap-4"><x-avatar :name="$tutor->user->name" :photo="$tutor->user->avatar_path" :user-id="$tutor->user->id" :live="$tutor->is_live" /><div><h1 class="text-2xl font-extrabold text-[#1B1836] sm:text-3xl"><x-mentor-live-badge :live="$tutor->is_live" />{{ $tutor->user->name }}@if($tutor->documents->whereIn('type', ['identity_document', 'qualification_document'])->where('status', 'approved')->pluck('type')->unique()->count() === 2)<span class="ml-2 inline-flex align-middle items-center gap-1 rounded-full border border-[#A7E1C2] bg-[#E7F7EE] px-2.5 py-1 text-xs font-bold text-[#116B3A]"><svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.415l-7.25 7.25a1 1 0 01-1.415 0l-3.25-3.25a1 1 0 011.415-1.415l2.542 2.543 6.542-6.543a1 1 0 011.416 0z" clip-rule="evenodd"/></svg>iDelta Verified</span>@endif</h1>@if($tutor->headline)<p class="mt-2 text-[#5F5B7A]">{{ $tutor->headline }}</p>@endif</div></div>
                <div class="flex flex-wrap gap-2">
                    @if(in_array('online', $tutor->modes ?? [], true))
                        @if($tutor->is_live)
                            <a href="{{ route('mentors.start-session', $tutor->slug) }}" class="inline-flex min-h-11 items-center rounded-xl bg-[#6425D9] px-5 text-sm font-semibold text-white hover:bg-[#5018B5] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#6425D9]">Start Session</a>
                            <a href="{{ route('mentors.book-session', $tutor->slug) }}" class="inline-flex min-h-11 items-center rounded-xl border border-[#6425D9] bg-white px-5 text-sm font-semibold text-[#6425D9] hover:bg-[#EDE5FF]">Book Session</a>
                        @else
                            <a href="{{ route('mentors.book-session', $tutor->slug) }}" class="inline-flex min-h-11 items-center rounded-xl bg-[#6425D9] px-5 text-sm font-semibold text-white hover:bg-[#5018B5] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#6425D9]">Book Session</a>
                        @endif
                    @endif
                    @auth @if(auth()->user()->role?->value === 'student')
                        @if($saved)<form method="POST" action="{{ route('student.bookmarks.destroy', $tutor) }}">@csrf @method('DELETE')<button class="min-h-11 rounded-xl border border-[#6425D9] bg-white px-4 text-sm font-semibold text-[#6425D9] hover:bg-[#EDE5FF]">Remove bookmark</button></form>@else<form method="POST" action="{{ route('student.bookmarks.store', $tutor) }}">@csrf<button class="min-h-11 rounded-xl border border-[#6425D9] bg-white px-4 text-sm font-semibold text-[#6425D9] hover:bg-[#EDE5FF]">Save mentor</button></form>@endif
                    @endif @endauth
                </div>
            </div>
        </header>

        <div class="grid gap-8 p-5 sm:p-8 lg:grid-cols-3">
            <div class="space-y-8 lg:col-span-2">
                @if($tutor->about)<section><h2 class="text-lg font-bold text-[#1B1836]">About</h2><p class="mt-2 whitespace-pre-line text-sm leading-6 text-[#5F5B7A]">{{ $tutor->about }}</p></section>@endif
                <section><h2 class="text-lg font-bold text-[#1B1836]">Subjects and levels</h2>
                    @if($teachingAssignments->isEmpty())<p class="mt-2 text-sm text-[#5F5B7A]">Teaching details are not listed yet.</p>@else<div class="mt-3 divide-y divide-[#E6E1F2] rounded-2xl border border-[#E6E1F2]">@foreach($teachingAssignments as $assignment)<div class="flex flex-wrap items-center justify-between gap-2 p-3 text-sm"><span class="font-semibold text-[#1B1836]">{{ $assignment->subject_name }}</span><span class="text-[#5F5B7A]">{{ $assignment->class_name }}{{ $assignment->board_name ? ' · '.$assignment->board_name : '' }}{{ $assignment->stream_name ? ' · '.$assignment->stream_name : '' }}</span></div>@endforeach</div>@endif
                </section>
                <section><h2 class="text-lg font-bold text-[#1B1836]">Availability</h2>
                    @if($tutor->available_today && $tutor->available_until?->isFuture())<p class="mt-2 text-sm font-medium text-[#1B1836]">Available today until {{ $tutor->available_until->timezone(config('app.timezone'))->format('g:i A') }}</p>@endif
                    @if($availability->isEmpty())<p class="mt-2 text-sm text-[#5F5B7A]">Contact is shared after a request is accepted; availability details can be discussed then.</p>@else<div class="mt-3 grid gap-2 sm:grid-cols-2">@foreach($availability as $slot)<div class="rounded-xl border border-[#E6E1F2] p-3 text-sm text-[#1B1836]"><span class="font-semibold">{{ ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'][$slot->weekday - 1] ?? 'Day' }}</span><span class="text-[#5F5B7A]"> · {{ substr($slot->start_time, 0, 5) }}–{{ substr($slot->end_time, 0, 5) }}</span><span class="block text-xs text-[#5F5B7A]">{{ $slot->mode === 'home' ? 'Home tuition' : ($slot->mode === 'online' ? 'Online' : 'Home tuition or online') }}</span></div>@endforeach</div>@endif
                </section>

                @if($reviews->isNotEmpty())<section><div class="flex flex-wrap items-center justify-between gap-2"><h2 class="text-lg font-bold text-[#1B1836]">Approved reviews</h2>@if($averageRating)<p class="text-sm font-semibold text-[#1B1836]">{{ number_format($averageRating, 1) }} / 5 · based on approved reviews</p>@endif</div><div class="mt-3 space-y-3">@foreach($reviews as $review)<article class="rounded-2xl border border-[#E6E1F2] p-4"><p class="text-sm font-semibold text-[#1B1836]">{{ $review->rating_overall }} / 5</p>@if($review->comment)<p class="mt-2 text-sm leading-6 text-[#5F5B7A]">{{ $review->comment }}</p>@endif</article>@endforeach</div><div class="mt-4">{{ $reviews->links() }}</div></section>@endif
            </div>

            <aside class="h-fit rounded-2xl border border-[#E6E1F2] p-5">
                <h2 class="text-lg font-bold text-[#1B1836]">Teaching details</h2>
                @if($tutor->qualification)<p class="mt-4 text-sm text-[#5F5B7A]"><span class="font-semibold text-[#1B1836]">Qualification</span><br>{{ $tutor->qualification }}</p>@endif
                <p class="mt-4 text-sm text-[#5F5B7A]"><span class="font-semibold text-[#1B1836]">Teaching languages</span><br>{{ $tutor->languages ? collect($tutor->languages)->map(fn ($language) => str($language)->title())->join(', ') : 'Not listed' }}</p>
                <p class="mt-4 text-sm text-[#5F5B7A]"><span class="font-semibold text-[#1B1836]">Areas</span><br>{{ $tutor->localities->isNotEmpty() ? $tutor->localities->pluck('name')->join(', ') : 'Area details not listed' }}</p>
                <p class="mt-4 text-sm text-[#5F5B7A]"><span class="font-semibold text-[#1B1836]">Modes</span><br>{{ $tutor->modes ? collect($tutor->modes)->map(fn ($mode) => $mode === 'home' ? 'Home tuition' : 'Online')->join(', ') : 'Not listed' }}</p>
                <div class="mt-4 border-t border-[#E6E1F2] pt-4"><h3 class="text-sm font-semibold text-[#1B1836]">Fees</h3>
                    @if(($minuteRate = $tutor->listedMinuteRate()) !== null && in_array('online', $tutor->modes ?? [], true))
                        <p class="mt-2 text-sm text-[#5F5B7A]">{{ $tutor->fee_per_minute === null ? 'From ' : '' }}<span class="font-semibold text-[#1B1836]">₹{{ rtrim(rtrim(number_format($minuteRate, 2, '.', ''), '0'), '.') }}</span> / minute online</p>
                    @endif
                    @if($tutor->fee_home_monthly)<p class="mt-3 text-sm text-[#5F5B7A]">Home tuition monthly fee: <span class="font-semibold text-[#1B1836]">₹{{ number_format($tutor->fee_home_monthly) }}</span></p>@endif
                </div>
                <p class="mt-4 text-xs leading-5 text-[#5F5B7A]">Mentor phone, email, and any online meeting link are shared only after the request is accepted.</p>
            </aside>
        </div>
    </article>
</div>
@endsection
