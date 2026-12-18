<x-layouts.student title="Review session">
    <div class="mb-6"><h2 class="text-2xl font-extrabold text-ink">Review your session</h2><p class="mt-1 text-sm text-muted">Your review is held for approval before it appears publicly.</p></div>
    <form method="POST" action="{{ route('student.reviews.store', $booking) }}" class="max-w-2xl space-y-5 rounded-2xl border border-line bg-white p-5 sm:p-7">@csrf
        <p class="font-semibold text-ink">Session with {{ $booking->tutor->user->name }}</p>
        @foreach(['overall'=>'Overall','qualification'=>'Qualification','expertise'=>'Subject expertise','communication'=>'Communication','value'=>'Value'] as $field=>$label)<div><label for="rating_{{ $field }}" class="mb-1 block text-sm font-semibold text-ink">{{ $label }}</label><select id="rating_{{ $field }}" name="rating_{{ $field }}" required class="min-h-11 w-full rounded-xl border border-line bg-white px-3"><option value="">Choose rating</option>@foreach(range(1,5) as $rating)<option value="{{ $rating }}" @selected(old('rating_'.$field)==$rating)>{{ $rating }}</option>@endforeach</select>@error('rating_'.$field)<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>@endforeach
        <div><label for="comment" class="mb-1 block text-sm font-semibold text-ink">Comment (optional)</label><textarea id="comment" name="comment" rows="4" maxlength="3000" class="w-full rounded-xl border border-line p-3">{{ old('comment') }}</textarea>@error('comment')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
        <button class="min-h-11 rounded-xl bg-brand-600 px-5 text-sm font-semibold text-white hover:bg-brand-700">Submit for approval</button>
    </form>
</x-layouts.student>
