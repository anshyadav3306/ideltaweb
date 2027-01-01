@props(['name', 'photo' => null, 'userId' => null, 'size' => 'h-10 w-10', 'live' => false])
@php($initials = collect(preg_split('/\s+/', trim($name)))->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->join(''))
<span {{ $attributes->class([$size, 'relative inline-flex shrink-0 items-center justify-center rounded-full bg-brand-100 text-sm font-bold text-brand-800']) }} style="{{ $live ? 'box-shadow: 0 0 0 2px #16a34a, 0 0 0 4px #fff' : '' }}">
    @if($photo)
        <img src="{{ str_starts_with($photo, 'http') ? $photo : ($userId ? route('avatars.show', ['user' => $userId, 'v' => substr(sha1($photo), 0, 12)]) : \Illuminate\Support\Facades\Storage::disk('public')->url($photo)) }}" alt="{{ $name }}" loading="lazy" decoding="async" class="h-full w-full rounded-full object-cover">
    @else
        <span aria-label="{{ $name }}">{{ $initials }}</span>
    @endif
    @if($live)
        <span class="inline-flex items-center justify-center rounded-full" style="position: absolute; right: -2px; bottom: -2px; width: 16px; height: 16px; border: 2px solid #fff; background-color: #16a34a" aria-label="Live now">
            <svg style="width: 8px; height: 8px; color: #fff" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.415l-7.25 7.25a1 1 0 01-1.415 0l-3.25-3.25a1 1 0 011.415-1.415l2.542 2.543 6.542-6.543a1 1 0 011.416 0z" clip-rule="evenodd"/></svg>
        </span>
    @endif
</span>
