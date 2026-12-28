@props(['title', 'admin' => false])
@php($user = auth()->user())
@php($role = $user?->role?->value)
<header class="sticky top-0 z-30 border-b border-line bg-white/95 px-4 py-3 backdrop-blur sm:px-6 lg:px-8">
    <div class="mx-auto flex max-w-screen-2xl items-center justify-between gap-4">
        @if($admin)<button type="button" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-brand-700 hover:bg-brand-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600 lg:hidden" @click="sidebarOpen = true" :aria-expanded="sidebarOpen" aria-controls="admin-sidebar" aria-label="Open admin menu"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>@endif
        <h1 class="min-w-0 flex-1 truncate text-lg font-bold text-ink sm:text-xl">{{ $title }}</h1>
        <div class="flex items-center gap-2 sm:gap-3">
            <div x-data="{ open: false }" class="relative">
                <button type="button" @click="open = !open" :aria-expanded="open" aria-controls="notification-menu" aria-label="Notifications" class="relative flex h-11 w-11 items-center justify-center rounded-xl text-brand-700 hover:bg-brand-50 focus-visible:outline-brand-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/></svg>
                    @if($unreadNotificationsCount > 0)<span class="absolute right-2 top-2 h-2.5 w-2.5 rounded-full border-2 border-white bg-brand-600" aria-label="Unread notifications"></span>@endif
                </button>
                <div id="notification-menu" x-cloak x-show="open" x-transition:enter="motion-transition" x-transition:enter-start="motion-from" x-transition:enter-end="motion-to" x-transition:leave="motion-transition" x-transition:leave-start="motion-to" x-transition:leave-end="motion-from" @click.outside="open = false" @keydown.escape.window="open = false" class="fixed left-2 right-2 top-16 z-50 w-auto overflow-hidden rounded-2xl border border-line bg-white shadow-xl sm:absolute sm:left-auto sm:right-0 sm:top-auto sm:z-auto sm:mt-2 sm:w-[22rem]">
                    <div class="flex items-center justify-between border-b border-line px-4 py-3"><h2 class="font-bold text-ink">Notifications</h2><a href="{{ route('notifications.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">View all</a></div>
                    <ul class="max-h-96 divide-y divide-line overflow-y-auto">
                        @forelse($latestNotifications as $notification)
                            <li class="px-4 py-3 {{ $notification->read_at ? '' : 'bg-brand-50/70' }}">
                                <p class="text-sm font-semibold text-ink">{{ data_get($notification->data, 'title', 'Update') }}</p>
                                <p class="mt-1 text-sm text-muted">{{ data_get($notification->data, 'message', '') }}</p>
                                @if(!$notification->read_at)
                                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="mt-2">@csrf<button class="text-xs font-semibold text-brand-700 hover:underline">Mark as read</button></form>
                                @endif
                            </li>
                        @empty
                            <li class="px-4 py-5 text-sm text-muted">No notifications yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
            <div x-data="{ open: false }" class="relative">
                <button type="button" @click="open = !open" :aria-expanded="open" aria-label="Open account menu" class="flex min-h-11 items-center gap-2 rounded-xl px-2 py-1.5 text-left hover:bg-brand-50 sm:px-3">
                    <x-avatar :name="$user->name" :photo="$user->avatar_path" :user-id="$user->id" size="h-8 w-8" />
                    <span class="hidden max-w-40 truncate text-sm font-semibold text-ink sm:block">{{ $user->name }}</span>
                    <svg class="hidden h-4 w-4 text-muted sm:block" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.22a.75.75 0 0 1 1.06 0L10 10.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.28a.75.75 0 0 1 0-1.06z" clip-rule="evenodd"/></svg>
                </button>
                <div x-cloak x-show="open" x-transition:enter="motion-transition" x-transition:enter-start="motion-from" x-transition:enter-end="motion-to" x-transition:leave="motion-transition" x-transition:leave-start="motion-to" x-transition:leave-end="motion-from" @click.outside="open = false" @keydown.escape.window="open = false" class="absolute right-0 mt-2 w-64 rounded-2xl border border-line bg-white p-2 shadow-xl">
                    <div class="border-b border-line px-3 py-2"><p class="text-xs font-semibold uppercase tracking-wide text-muted">Profile</p><p class="mt-1 text-sm font-semibold text-ink">{{ $user->name }}</p><p class="break-all text-xs text-muted">{{ $user->email }}</p></div>
                    @if($role === 'student')<a href="{{ route('home') }}" class="mt-1 block rounded-lg px-3 py-2 text-sm font-medium text-ink hover:bg-brand-50">Public home page</a><a href="{{ route('student.profile') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-ink hover:bg-brand-50">Profile and settings</a>@endif
                    @if($role === 'tutor')<a href="{{ route('tutor.profile') }}" class="mt-1 block rounded-lg px-3 py-2 text-sm font-medium text-ink hover:bg-brand-50">Mentor profile</a><a href="{{ route('tutor.account') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-ink hover:bg-brand-50">Account settings</a>@endif
                    <a href="{{ route('notifications.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-ink hover:bg-brand-50">Notifications</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-brand-700 hover:bg-brand-50">Log out</button></form>
                </div>
            </div>
        </div>
    </div>
</header>
