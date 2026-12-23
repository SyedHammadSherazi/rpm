<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | RPM Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-100 text-slate-800">
@php
    $navItems = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['label' => 'Products', 'route' => 'admin.products.index', 'match' => 'admin.products.*', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
        ['label' => 'Categories', 'route' => 'admin.categories.index', 'match' => 'admin.categories.*', 'icon' => 'M4 6a2 2 0 012-2h4l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2V6z'],
        ['label' => 'Brands', 'route' => 'admin.brands.index', 'match' => 'admin.brands.*', 'icon' => 'M7 7h.01M7 3h5l9.5 9.5a2 2 0 010 2.8l-5.2 5.2a2 2 0 01-2.8 0L4 11V3a0 0 0 017 0z'],
        ['label' => 'Bike Models', 'route' => 'admin.bike-models.index', 'match' => 'admin.bike-models.*', 'icon' => 'M5 17a3 3 0 106 0 3 3 0 00-6 0zm10 0a3 3 0 106 0 3 3 0 00-6 0zM8 17l3-7h4l2 4M11 10L9 6h3'],
        ['label' => 'Orders', 'route' => 'admin.orders.index', 'match' => 'admin.orders.*', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2M9 12h6M9 16h6'],
        ['label' => 'Site Settings', 'route' => 'admin.settings.edit', 'match' => 'admin.settings.*', 'icon' => 'M10.3 4.3a1.7 1.7 0 013.4 0l.2 1.1a1.7 1.7 0 002.5 1.1l1-.6a1.7 1.7 0 012.3 2.3l-.6 1a1.7 1.7 0 001.1 2.5l1.1.2a1.7 1.7 0 010 3.4l-1.1.2a1.7 1.7 0 00-1.1 2.5l.6 1a1.7 1.7 0 01-2.3 2.3l-1-.6a1.7 1.7 0 00-2.5 1.1l-.2 1.1a1.7 1.7 0 01-3.4 0l-.2-1.1a1.7 1.7 0 00-2.5-1.1l-1 .6a1.7 1.7 0 01-2.3-2.3l.6-1a1.7 1.7 0 00-1.1-2.5l-1.1-.2a1.7 1.7 0 010-3.4l1.1-.2a1.7 1.7 0 001.1-2.5l-.6-1a1.7 1.7 0 012.3-2.3l1 .6a1.7 1.7 0 002.5-1.1z M12 9a3 3 0 100 6 3 3 0 000-6z'],
    ];
@endphp

<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside class="hidden md:flex w-64 shrink-0 flex-col bg-slate-900 text-slate-300">
        <div class="flex items-center gap-3 px-6 py-5 border-b border-slate-800">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-red-600 font-bold text-white">RPM</div>
            <div>
                <p class="font-semibold text-white leading-tight">Admin Panel</p>
                <p class="text-xs text-slate-400">Bike Spare Parts</p>
            </div>
        </div>

        <nav class="flex-1 px-3 py-6 space-y-1">
            @foreach ($navItems as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
                          {{ $active ? 'bg-indigo-600 text-white shadow' : 'hover:bg-slate-800 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                    </svg>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="border-t border-slate-800 px-3 py-4 space-y-1">
            <a href="{{ url('/') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-800 hover:text-white">View storefront</a>
            <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-800 hover:text-white">My profile</a>
        </div>
    </aside>

    {{-- Main column --}}
    <div class="flex flex-1 min-w-0 flex-col">
        <header class="sticky top-0 z-10 flex items-center justify-between gap-4 border-b border-slate-200 bg-white px-6 py-4">
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">@yield('breadcrumb', 'Admin')</p>
                <h1 class="text-xl font-semibold text-slate-900">@yield('heading')</h1>
            </div>

            <div class="flex items-center gap-4">
                {{-- Notifications bell: polls pending orders over AJAX --}}
                <div class="relative" id="notif-root" data-url="{{ route('admin.notifications') }}">
                    <button type="button" id="notif-btn" aria-label="Notifications" aria-expanded="false"
                            class="relative rounded-full p-2 text-slate-600 hover:bg-slate-100">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-5-5.9V4a1 1 0 00-2 0v1.1A6 6 0 006 11v3.2a2 2 0 01-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span id="notif-badge" class="absolute -right-0.5 -top-0.5 hidden h-5 min-w-[20px] items-center justify-center rounded-full bg-red-600 px-1 text-xs font-bold text-white ring-2 ring-white">0</span>
                    </button>

                    <div id="notif-panel" class="absolute right-0 z-30 mt-2 hidden w-96 max-w-[90vw] overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">
                        <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
                            <p class="font-semibold text-slate-900">Pending orders</p>
                            <span id="notif-count-text" class="text-xs text-slate-500"></span>
                        </div>
                        <ul id="notif-list" class="max-h-96 divide-y divide-slate-100 overflow-y-auto"></ul>
                        <div class="border-t border-slate-200 px-4 py-2.5 text-center">
                            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="text-sm font-medium text-indigo-600 hover:underline">View all pending orders →</a>
                        </div>
                    </div>
                </div>


                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Log out
                    </button>
                </form>
            </div>
        </header>

        {{-- Mobile nav --}}
        <nav class="flex gap-2 overflow-x-auto border-b border-slate-200 bg-white px-4 py-2 md:hidden">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="shrink-0 rounded-full px-3 py-1.5 text-sm font-medium
                          {{ request()->routeIs($item['match']) ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <main class="flex-1 p-6">
            @if (session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="alert">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z" /></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="px-6 pb-6 text-xs text-slate-400">
            © {{ date('Y') }} RPM Bike Spares · Admin panel
        </footer>
    </div>
</div>
{{-- Toast for new orders --}}
<div id="admin-toast" class="fixed bottom-5 right-5 z-50 hidden max-w-sm rounded-xl border-l-4 border-red-500 bg-slate-900 px-5 py-4 text-sm text-white shadow-2xl"></div>

<script>
(function () {
    var root = document.getElementById('notif-root');
    if (!root) return;

    var btn = document.getElementById('notif-btn');
    var badge = document.getElementById('notif-badge');
    var panel = document.getElementById('notif-panel');
    var list = document.getElementById('notif-list');
    var countText = document.getElementById('notif-count-text');
    var toast = document.getElementById('admin-toast');
    var KEY = 'rpm_admin_last_seen_order';
    var lastSeen = parseInt(localStorage.getItem(KEY), 10);
    var toastTimer = null;
    var pollTimer = null;

    function showToast(message) {
        toast.textContent = message;
        toast.classList.remove('hidden');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { toast.classList.add('hidden'); }, 6000);
    }

    function renderList(orders) {
        list.textContent = '';
        if (!orders.length) {
            var empty = document.createElement('li');
            empty.className = 'px-4 py-8 text-center text-sm text-slate-500';
            empty.textContent = 'No pending orders. You are all caught up.';
            list.appendChild(empty);
            return;
        }
        orders.forEach(function (order) {
            var li = document.createElement('li');
            var a = document.createElement('a');
            a.href = order.url;
            a.className = 'flex items-start justify-between gap-3 px-4 py-3 hover:bg-slate-50';

            var left = document.createElement('div');
            left.className = 'min-w-0';
            var title = document.createElement('p');
            title.className = 'font-mono text-sm font-semibold text-slate-900';
            title.textContent = order.order_number;
            var who = document.createElement('p');
            who.className = 'truncate text-xs text-slate-500';
            who.textContent = order.customer_name + ' · ' + order.time;
            left.appendChild(title);
            left.appendChild(who);

            var right = document.createElement('p');
            right.className = 'shrink-0 text-sm font-semibold text-slate-900';
            right.textContent = 'Rs. ' + order.total;

            a.appendChild(left);
            a.appendChild(right);
            li.appendChild(a);
            list.appendChild(li);
        });
    }

    function renderCount(count) {
        badge.textContent = count > 99 ? '99+' : count;
        badge.classList.toggle('hidden', count === 0);
        badge.classList.toggle('inline-flex', count > 0);
        countText.textContent = count + ' pending';
    }

    function poll() {
        fetch(root.dataset.url, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            renderCount(data.count);
            renderList(data.orders);

            if (isNaN(lastSeen)) {
                // First visit: remember the current position without a toast.
                lastSeen = data.latest_id;
            } else if (data.latest_id > lastSeen) {
                var newest = data.orders[0];
                if (newest) {
                    showToast('New order ' + newest.order_number + ' from ' + newest.customer_name + ' · Rs. ' + newest.total);
                }
                lastSeen = data.latest_id;
            }
            localStorage.setItem(KEY, String(lastSeen));
        })
        .catch(function () { /* network blip: try again on the next tick */ });
    }

    btn.addEventListener('click', function (event) {
        event.stopPropagation();
        var open = panel.classList.toggle('hidden') === false;
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) poll();
    });

    document.addEventListener('click', function (event) {
        if (!root.contains(event.target) && !panel.classList.contains('hidden')) {
            panel.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
        }
    });

    function startPolling() {
        clearInterval(pollTimer);
        pollTimer = setInterval(function () {
            if (!document.hidden) poll();
        }, 20000);
    }

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) poll();
    });

    poll();
    startPolling();
})();
</script>
</body>
</html>
