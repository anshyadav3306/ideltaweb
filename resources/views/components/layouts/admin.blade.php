@props(['title' => 'Admin'])
@php
    $pendingItems = app(\App\Support\AdminAttention::class)->pending();
    $attentionByRoute = collect($pendingItems)->keyBy('route');
    $navigation = [
        'Workspace' => [
            ['label' => 'Overview', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'overview'],
            ['label' => 'Mentors', 'route' => 'admin.mentors.index', 'active' => 'admin.mentors.*', 'icon' => 'mentors'],
            ['label' => 'Students', 'route' => 'admin.students', 'active' => 'admin.students*', 'icon' => 'students'],
            ['label' => 'Requests', 'route' => 'admin.requests', 'active' => 'admin.requests*', 'icon' => 'requests'],
            ['label' => 'Sessions', 'route' => 'admin.sessions', 'active' => 'admin.sessions*', 'icon' => 'sessions'],
            ['label' => 'Session issues', 'route' => 'admin.session-issues', 'active' => 'admin.session-issues', 'icon' => 'messages'],
            ['label' => 'Payments & payouts', 'route' => 'admin.payments', 'active' => 'admin.payments', 'icon' => 'payments'],
            ['label' => 'Refund requests', 'route' => 'admin.refunds', 'active' => 'admin.refunds*', 'icon' => 'payments'],
        ],
        'Moderation' => [
            ['label' => 'Reviews', 'route' => 'admin.reviews', 'active' => 'admin.reviews*', 'icon' => 'reviews'],
            ['label' => 'Contact messages', 'route' => 'admin.messages', 'active' => 'admin.messages*', 'icon' => 'messages'],
            ['label' => 'Activity log', 'route' => 'admin.activity', 'active' => 'admin.activity*', 'icon' => 'overview'],
            ['label' => 'Notifications', 'route' => 'notifications.index', 'active' => 'notifications.*', 'icon' => 'notifications'],
        ],
        'Configuration' => [
            ['label' => 'Settings', 'route' => 'admin.settings', 'active' => 'admin.settings*', 'icon' => 'settings'],
        ],
    ];
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · iDelta</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=1">
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}?v=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAF8FF] font-sans text-ink antialiased">
    <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="min-h-screen lg:grid lg:grid-cols-[17rem_minmax(0,1fr)]">
        <aside
            :class="sidebarOpen ? 'translate-x-0 visible' : '-translate-x-full invisible lg:visible'"
            id="admin-sidebar"
            class="motion-sidebar fixed inset-y-0 left-0 z-50 flex w-[17rem] flex-col overflow-y-auto bg-[#2A0F63] px-4 py-6 pb-[max(1.5rem,env(safe-area-inset-bottom))] text-white transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
        >
            <div class="mb-8 flex items-center justify-between px-3">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-[#2A0F63]">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
                        </svg>
                    </span>
                    <span>
                        <span class="block text-xl font-extrabold">iDelta</span>
                        <span class="block text-xs text-[#EDE5FF]">Administration</span>
                    </span>
                </a>
                <button type="button" class="rounded-lg p-2 hover:bg-white/10 lg:hidden" @click="sidebarOpen = false" aria-label="Close menu">×</button>
            </div>

            <nav aria-label="Admin navigation" class="space-y-7">
                @foreach($navigation as $group => $links)
                    <div>
                        <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-[#EDE5FF]">{{ $group }}</p>
                        <div class="space-y-1">
                            @foreach($links as $link)
                                <a href="{{ route($link['route']) }}"
                                    @click="sidebarOpen = false"
                                    @if(request()->routeIs($link['active'])) aria-current="page" @endif
                                    @class([
                                        'flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white',
                                        'bg-white text-[#2A0F63]' => request()->routeIs($link['active']),
                                        'text-white hover:bg-white/10' => ! request()->routeIs($link['active']),
                                    ])>
                                    <x-admin-icon :name="$link['icon']" />
                                    <span class="flex-1">{{ $link['label'] }}</span>
                                    @if($attentionByRoute->has($link['route']))
                                        <span class="rounded-full bg-brand-100 px-2 py-0.5 text-xs font-bold text-brand-900"
                                              aria-label="{{ $attentionByRoute[$link['route']]['count'] }} items needing attention">{{ $attentionByRoute[$link['route']]['count'] }}</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            <a href="{{ route('home') }}" class="mt-auto rounded-xl px-3 py-3 text-sm font-semibold text-[#EDE5FF] hover:bg-white/10">
                Visit website ↗
            </a>
        </aside>

        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-[#1B1836]/50 lg:hidden" aria-hidden="true"></div>

        <div class="min-w-0">
            <x-panels.topbar :title="$title" admin />
            <main class="mx-auto min-h-[calc(100vh-4rem)] w-full max-w-screen-2xl px-4 py-6 sm:px-6 lg:px-8">
                @if($pendingItems)
                    <section aria-label="Items needing attention" class="mb-5 rounded-2xl border-2 border-brand-200 bg-brand-100 p-4 sm:p-5">
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-600 text-white" aria-hidden="true">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/></svg>
                            </span>
                            <div class="min-w-0">
                                <h2 class="font-extrabold text-brand-900">You have items to review</h2>
                                <p class="mt-1 text-sm text-ink">Open a queue below to check the latest activity.</p>
                                <div class="mt-3 flex flex-wrap gap-2">
                                    @foreach($pendingItems as $item)
                                        <a href="{{ route($item['route'], $item['filters']) }}"
                                           class="inline-flex min-h-9 items-center gap-2 rounded-full border border-brand-200 bg-white px-3 text-sm font-semibold text-brand-800 hover:bg-brand-50">
                                            {{ $item['label'] }} <span class="rounded-full bg-brand-600 px-2 py-0.5 text-xs text-white">{{ $item['count'] }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </section>
                @endif
                @if($errors->any())
                    <div role="alert" class="mb-5 rounded-xl border border-brand-200 bg-white p-4 text-sm text-ink">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
    <x-toast />
</body>
</html>
