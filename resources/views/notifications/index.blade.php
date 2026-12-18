@php
    $role = auth()->user()->role instanceof \BackedEnum ? auth()->user()->role->value : auth()->user()->role;
    $panel = match ($role) { 'student' => 'student', 'tutor' => 'tutor', default => 'admin' };
@endphp
<x-dynamic-component :component="'layouts.'.$panel" title="Notifications">
    <div class="mx-auto max-w-4xl">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3"><div><h2 class="text-2xl font-extrabold text-ink">Notifications</h2><p class="mt-1 text-sm text-muted">Account updates sent to you by iDelta.</p></div>
            @if(auth()->user()->unreadNotifications()->exists())<form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button class="min-h-11 rounded-xl border border-brand-600 px-4 text-sm font-semibold text-brand-700 hover:bg-brand-50">Mark all as read</button></form>@endif
        </div>
        @if($notifications->isEmpty())
            <x-empty-state title="No notifications yet" description="Updates will appear here when they are available." />
        @else
            <ul class="divide-y divide-line overflow-hidden rounded-2xl border border-line bg-white">
                @foreach($notifications as $notification)
                    <li class="flex flex-col gap-3 p-4 sm:flex-row sm:items-start sm:justify-between sm:p-5 {{ $notification->read_at ? '' : 'bg-brand-50/60' }}">
                        <div class="min-w-0"><div class="flex items-center gap-2"><h3 class="font-bold text-ink">{{ data_get($notification->data, 'title', 'Update') }}</h3>@if(!$notification->read_at)<span class="h-2 w-2 rounded-full bg-brand-600" aria-label="Unread"></span>@endif</div><p class="mt-1 text-sm leading-6 text-muted">{{ data_get($notification->data, 'message', '') }}</p><time class="mt-2 block text-xs text-muted" datetime="{{ $notification->created_at->toIso8601String() }}">{{ $notification->created_at->diffForHumans() }}</time></div>
                        @if(!$notification->read_at)<form method="POST" action="{{ route('notifications.read', $notification->id) }}">@csrf<button class="min-h-11 whitespace-nowrap rounded-xl px-3 text-sm font-semibold text-brand-700 hover:bg-white">Mark as read</button></form>@endif
                    </li>
                @endforeach
            </ul>
            <div class="mt-5">{{ $notifications->links() }}</div>
        @endif
    </div>
</x-dynamic-component>
