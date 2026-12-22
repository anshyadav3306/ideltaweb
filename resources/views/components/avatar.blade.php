@props(['name', 'photo' => null, 'userId' => null, 'size' => 'h-10 w-10'])
@php($initials = collect(preg_split('/\s+/', trim($name)))->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->join(''))
<span {{ $attributes->class([$size, 'inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full bg-brand-100 text-sm font-bold text-brand-800']) }}>
    @if($photo)
        <img src="{{ str_starts_with($photo, 'http') ? $photo : ($userId ? route('avatars.show', ['user' => $userId, 'v' => substr(sha1($photo), 0, 12)]) : \Illuminate\Support\Facades\Storage::disk('public')->url($photo)) }}" alt="{{ $name }}" class="h-full w-full object-cover">
    @else
        <span aria-label="{{ $name }}">{{ $initials }}</span>
    @endif
</span>
