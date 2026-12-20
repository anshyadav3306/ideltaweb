@extends('layouts.public')
@section('title', 'Find Mentors Near You – iDelta Navi Mumbai')

@section('content')
<section class="bg-[#FAF8FF] py-10 sm:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <nav aria-label="Breadcrumb" class="mb-6 flex items-center gap-2 text-sm text-[#5F5B7A]"><a href="{{ route('home') }}" class="underline-offset-4 hover:underline">Home</a><span aria-hidden="true">/</span><span class="font-medium text-[#1B1836]">Find a mentor</span></nav>
        <div class="text-center">
            <h1 class="text-3xl font-extrabold text-[#1B1836] sm:text-4xl">Find a Mentor in Navi Mumbai</h1>
            <p class="mx-auto mt-3 max-w-2xl text-base text-[#5F5B7A]">Browse profiles that have completed iDelta’s identity and qualification checks.</p>
        </div>

        <form method="GET" action="{{ route('tutors') }}" class="mx-auto mt-8 grid max-w-5xl gap-3 rounded-2xl border border-[#E6E1F2] bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-6">
            <div class="lg:col-span-2"><label for="q" class="sr-only">Search mentors, subjects or areas</label><input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Mentor, subject or area" class="min-h-11 w-full rounded-xl border border-[#E6E1F2] px-3 text-sm text-[#1B1836] focus:border-[#6425D9] focus:outline-none focus:ring-2 focus:ring-[#EDE5FF]"></div>
            <div><label for="subject" class="sr-only">Subject</label><select id="subject" name="subject" class="min-h-11 w-full rounded-xl border border-[#E6E1F2] bg-white px-3 text-sm text-[#1B1836] focus:border-[#6425D9] focus:outline-none focus:ring-2 focus:ring-[#EDE5FF]"><option value="">Any subject</option>@foreach($subjects as $subject)<option value="{{ $subject->id }}" @selected((string) ($filters['subject'] ?? '') === (string) $subject->id)>{{ $subject->name }}</option>@endforeach</select></div>
            <div><label for="class" class="sr-only">Class or level</label><select id="class" name="class" class="min-h-11 w-full rounded-xl border border-[#E6E1F2] bg-white px-3 text-sm text-[#1B1836] focus:border-[#6425D9] focus:outline-none focus:ring-2 focus:ring-[#EDE5FF]"><option value="">Any class</option>@foreach($classes as $class)<option value="{{ $class->id }}" @selected((string) ($filters['class'] ?? '') === (string) $class->id)>{{ $class->name }}</option>@endforeach</select></div>
            <div><label for="locality" class="sr-only">Area</label><select id="locality" name="locality" class="min-h-11 w-full rounded-xl border border-[#E6E1F2] bg-white px-3 text-sm text-[#1B1836] focus:border-[#6425D9] focus:outline-none focus:ring-2 focus:ring-[#EDE5FF]"><option value="">Any area</option>@foreach($localities as $locality)<option value="{{ $locality->id }}" @selected((string) ($filters['locality'] ?? '') === (string) $locality->id)>{{ $locality->name }}</option>@endforeach</select></div>
            <div><label for="mode" class="sr-only">Teaching mode</label><select id="mode" name="mode" class="min-h-11 w-full rounded-xl border border-[#E6E1F2] bg-white px-3 text-sm text-[#1B1836] focus:border-[#6425D9] focus:outline-none focus:ring-2 focus:ring-[#EDE5FF]"><option value="">Any mode</option><option value="home" @selected(($filters['mode'] ?? '') === 'home')>Home tuition</option><option value="online" @selected(($filters['mode'] ?? '') === 'online')>Online</option></select></div>
            <div><label for="board" class="sr-only">Board</label><select id="board" name="board" class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm"><option value="">Any board</option>@foreach($boards as $board)<option value="{{ $board->id }}" @selected((string) ($filters['board'] ?? '') === (string) $board->id)>{{ $board->name }}</option>@endforeach</select></div>
            <div><label for="stream" class="sr-only">Stream</label><select id="stream" name="stream" class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm"><option value="">Any stream</option>@foreach($streams as $stream)<option value="{{ $stream->id }}" @selected((string) ($filters['stream'] ?? '') === (string) $stream->id)>{{ $stream->name }}</option>@endforeach</select></div>
            <div class="flex gap-2 sm:col-span-2 lg:col-span-6"><button class="min-h-11 rounded-xl bg-[#6425D9] px-5 text-sm font-semibold text-white hover:bg-[#5018B5] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#6425D9]">Search mentors</button><a href="{{ route('tutors') }}" class="inline-flex min-h-11 items-center rounded-xl border border-[#E6E1F2] px-5 text-sm font-semibold text-[#1B1836] hover:bg-[#F6F2FF] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#6425D9]">Clear filters</a></div>
        </form>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10" aria-labelledby="directory-heading">
    <h2 id="directory-heading" class="mb-5 text-xl font-bold text-[#1B1836]">Available mentor profiles</h2>
    @if($tutors->isEmpty())
        <div class="rounded-2xl border border-[#E6E1F2] bg-white px-5 py-12 text-center sm:px-10">
            <h3 class="text-lg font-bold text-[#1B1836]">No matching mentor profiles yet</h3>
            <p class="mx-auto mt-2 max-w-xl text-sm text-[#5F5B7A]">Try changing your filters or send a request describing the help you need. We’ll show profiles here after they are approved.</p>
            <div class="mt-5 flex flex-wrap justify-center gap-3"><a href="{{ route('request.create') }}" class="inline-flex min-h-11 items-center rounded-xl bg-[#6425D9] px-5 text-sm font-semibold text-white hover:bg-[#5018B5]">Send a learning request</a><a href="{{ route('become-tutor') }}" class="inline-flex min-h-11 items-center rounded-xl border border-[#6425D9] px-5 text-sm font-semibold text-[#6425D9] hover:bg-[#F6F2FF]">Apply as a mentor</a></div>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach($tutors as $tutor)
                <article class="flex h-full flex-col rounded-2xl border border-[#E6E1F2] bg-white p-5 shadow-sm">
                    <div class="flex items-start gap-3"><x-avatar :name="$tutor->user->name" :photo="$tutor->user->avatar_path" /><div class="min-w-0"><h3 class="font-bold text-[#1B1836]">{{ $tutor->user->name }}</h3>@if($tutor->headline)<p class="mt-1 text-sm text-[#5F5B7A]">{{ $tutor->headline }}</p>@endif</div></div>
                    @if($tutor->qualification)<p class="mt-4 text-sm text-[#1B1836]"><span class="font-semibold">Qualification:</span> {{ $tutor->qualification }}</p>@endif
                    @if($tutor->subjects->isNotEmpty())<p class="mt-3 text-sm text-[#5F5B7A]"><span class="font-semibold text-[#1B1836]">Subjects:</span> {{ $tutor->subjects->pluck('name')->unique()->join(', ') }}</p>@endif
                    @if($tutor->localities->isNotEmpty())<p class="mt-2 text-sm text-[#5F5B7A]"><span class="font-semibold text-[#1B1836]">Areas:</span> {{ $tutor->localities->pluck('name')->join(', ') }}</p>@endif
                    @if($tutor->modes)<p class="mt-2 text-sm text-[#5F5B7A]"><span class="font-semibold text-[#1B1836]">Teaching:</span> {{ collect($tutor->modes)->map(fn ($mode) => $mode === 'home' ? 'Home tuition' : 'Online')->join(', ') }}</p>@endif
                    <div class="mt-3 text-sm font-semibold text-[#1B1836]">
                        @if($tutor->rates->isNotEmpty())
                            From ₹{{ number_format($tutor->rates->min('fee_inr')) }} per listed session
                        @elseif($tutor->fee_home_monthly)
                            ₹{{ number_format($tutor->fee_home_monthly) }} / month
                        @else
                            Fee details shared before confirmation
                        @endif
                    </div>
                    <div class="mt-auto flex flex-wrap gap-2 pt-5"><a href="{{ route('mentors.show', $tutor->slug) }}" class="inline-flex min-h-11 items-center rounded-xl border border-[#6425D9] px-4 text-sm font-semibold text-[#6425D9] hover:bg-[#F6F2FF] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#6425D9]">View profile</a><a href="{{ route('request.create', ['type' => 'general', 'tutor' => $tutor->slug]) }}" class="inline-flex min-h-11 items-center rounded-xl bg-[#6425D9] px-4 text-sm font-semibold text-white hover:bg-[#5018B5] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#6425D9]">Request this mentor</a>
                        @auth
                            @if(auth()->user()->role?->value === 'student')
                                @if(in_array($tutor->id, $savedTutorIds))<form method="POST" action="{{ route('student.bookmarks.destroy', $tutor) }}">@csrf @method('DELETE')<button class="min-h-11 rounded-xl border border-[#E6E1F2] px-4 text-sm font-semibold text-[#1B1836] hover:bg-[#F6F2FF]">Remove bookmark</button></form>@else<form method="POST" action="{{ route('student.bookmarks.store', $tutor) }}">@csrf<button class="min-h-11 rounded-xl border border-[#6425D9] px-4 text-sm font-semibold text-[#6425D9] hover:bg-[#F6F2FF]">Save mentor</button></form>@endif
                            @endif
                        @endauth
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-6">{{ $tutors->links() }}</div>
    @endif
</section>
@endsection
