@extends('layouts.public')
@section('title', 'Browse Subjects – iDelta Navi Mumbai')

@section('content')
<header class="bg-gradient-to-r from-brand-700 to-brand-500 py-14 text-white">
    <div class="mx-auto max-w-7xl px-4 text-center sm:px-6">
        <h1 data-motion-hero class="mb-3 text-3xl font-extrabold sm:text-4xl">Explore Subjects</h1>
        <p class="mx-auto max-w-xl text-lg text-brand-100">Browse subjects by class, board and stream. Offerings can vary by school.</p>
    </div>
</header>

<section class="mx-auto max-w-7xl px-4 py-10 sm:px-6">
    <form method="GET" action="{{ route('subjects') }}" class="mb-8 grid gap-3 rounded-2xl border border-line bg-white p-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="relative sm:col-span-2 lg:col-span-4"
             x-data="subjectSearch(@js(route('subjects.suggestions')), @js($filters['q'] ?? ''))"
             @click.outside="open = false" @focusout="if (!$el.contains($event.relatedTarget)) open = false">
            <label for="subject-search" class="mb-1 block text-sm font-semibold text-ink">Search subjects</label>
            <input id="subject-search" name="q" type="search" maxlength="100" value="{{ $filters['q'] ?? '' }}"
                   x-model="query" @input.debounce.200ms="suggest()" @focus="suggest()"
                   role="combobox" aria-autocomplete="list" aria-controls="subject-suggestions"
                   :aria-expanded="open" :aria-activedescendant="open && active >= 0 ? 'subject-option-' + active : null"
                   @keydown.arrow-down.prevent="move(1)" @keydown.arrow-up.prevent="move(-1)"
                   @keydown.escape="open = false" @keydown.enter="enter($event)"
                   placeholder="Search by subject name"
                   class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-100">
            <ul id="subject-suggestions" role="listbox" x-cloak x-show="open"
                class="absolute z-10 mt-1 w-full rounded-xl border border-line bg-white p-1 shadow-lg">
                <template x-for="(name, index) in suggestions" :key="name">
                    <li role="option" :id="'subject-option-' + index" :aria-selected="active === index"
                        @mousedown.prevent @click="choose(name)" :class="active === index ? 'bg-brand-50' : ''"
                        class="cursor-pointer rounded-lg px-3 py-2 text-sm text-ink hover:bg-brand-50" x-text="name"></li>
                </template>
            </ul>
        </div>
        @foreach(['board' => ['Board', $boards], 'class' => ['Class', $classes], 'stream' => ['Stream', $streams]] as $key => [$label, $items])
            <div>
                <label for="catalogue-{{ $key }}" class="mb-1 block text-sm font-semibold text-ink">{{ $label }}</label>
                <select id="catalogue-{{ $key }}" name="{{ $key }}" class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm">
                    <option value="">All {{ strtolower($label) }}s</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}" @selected((string) ($filters[$key] ?? '') === (string) $item->id)>{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
        @endforeach
        <div class="flex items-end gap-2">
            <button class="min-h-11 rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Apply</button>
            <a href="{{ route('subjects') }}" class="inline-flex min-h-11 items-center rounded-xl border border-line px-4 text-sm font-semibold text-brand-700">Clear</a>
        </div>
    </form>
    <h2 class="mb-5 text-2xl font-extrabold text-ink">Subject catalogue</h2>
    @if($subjects->isEmpty())
        <p class="rounded-2xl border border-line bg-white p-5 text-muted">No subjects match these filters. Try clearing the filters.</p>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($subjects as $subject)
                <article class="rounded-2xl border border-line bg-white p-5">
                    <h3 class="font-bold text-ink">{{ $subject->subject_name }}</h3>
                    <p class="mt-1 text-sm text-muted">{{ $subject->class_name }}{{ $subject->board_name ? ' · '.$subject->board_name : '' }}{{ $subject->stream_name ? ' · '.$subject->stream_name : '' }}</p>
                    <a class="mt-3 inline-flex min-h-10 items-center text-sm font-semibold text-brand-700 underline-offset-4 hover:underline" href="{{ route('tutors', ['subject' => $subject->subject_id, 'class' => $subject->class_id, 'board' => $subject->board_id, 'stream' => $subject->stream_id]) }}">Find matching mentors</a>
                </article>
            @endforeach
        </div>
        <div class="mt-8">{{ $subjects->links() }}</div>
    @endif
</section>
@endsection
