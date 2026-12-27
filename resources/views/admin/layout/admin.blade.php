<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · Spring Realty</title>
    <link rel="icon" type="image/png" href="{{ asset('fav.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    <script>
        // Dark is the default. Light is opt-in only when the admin chooses it.
        if (document.cookie.split('; ').includes('admin-theme=light')) {
            document.documentElement.classList.add('theme-light');
        }
    </script>
</head>
<body class="adm-body">
    @php
        $propertyLogsActive = request()->routeIs('admin.properties.*') && request()->query('view') === 'log';
        $propertiesActive = request()->routeIs('admin.properties.*') && ! $propertyLogsActive;
        $navPropertyCount = \App\Models\Property::count();
        $navDevelopmentCount = \App\Models\Development::count();
    @endphp
    <div id="admin-sidebar-overlay" class="adm-sidebar-overlay hidden" aria-hidden="true"></div>

    <aside id="admin-sidebar" class="adm-sidebar" aria-label="Admin navigation">
        <div class="flex items-center justify-between px-5 pb-5 pt-6">
            <a href="{{ route('admin.properties.index') }}" class="flex items-center gap-3 no-underline">
                <span class="adm-brand-mark">SR</span>
                <span class="block">
                    <span class="block text-sm font-bold leading-tight" style="color: var(--adm-ink)">Spring Realty</span>
                    <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-[0.16em]" style="color: var(--adm-faint)">Admin workspace</span>
                </span>
            </a>
            <button type="button" onclick="document.getElementById('admin-sidebar').classList.remove('is-open'); document.getElementById('admin-sidebar-overlay').classList.add('hidden');" class="adm-icon-btn lg:hidden" aria-label="Close menu">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-3.5">
            <p class="adm-nav-label">Portfolio</p>
            <a href="{{ route('admin.properties.index') }}" class="adm-nav-link {{ $propertiesActive ? 'is-active' : '' }}">
                <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m4.5-6H16.5m-1.5 3H16.5m-1.5 3H16.5M9 21v-3.75a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5V21"/></svg>
                <span class="flex-1">Properties</span>
                <span class="text-[11px] font-medium tabular-nums" style="color: var(--adm-faint)">{{ number_format($navPropertyCount) }}</span>
            </a>
            <a href="{{ route('admin.developments.index') }}" class="adm-nav-link {{ request()->routeIs('admin.developments.*') ? 'is-active' : '' }}">
                <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5M4.5 21V8.25L12 3l7.5 5.25V21M9 9.75h1.5m-1.5 3h1.5m3-3H15m-1.5 3H15M10.5 21v-3.75h3V21"/></svg>
                <span class="flex-1">Developments</span>
                <span class="text-[11px] font-medium tabular-nums" style="color: var(--adm-faint)">{{ number_format($navDevelopmentCount) }}</span>
            </a>

            <p class="adm-nav-label mt-6">Activity</p>
            <a href="{{ route('admin.properties.index', ['view' => 'log']) }}" class="adm-nav-link {{ $propertyLogsActive ? 'is-active' : '' }}">
                <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Property Logs
            </a>
        </nav>

        <div class="mt-auto space-y-2 border-t px-3.5 py-4" style="border-color: var(--adm-line)">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="adm-footer-link">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5M10.5 13.5L20.25 3.75M15.75 3.75h4.5v4.5"/></svg>
                Back to website
            </a>

            <div class="adm-user-card">
                <span class="adm-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-xs font-semibold" style="color: var(--adm-ink)">{{ auth()->user()->name ?? 'Administrator' }}</p>
                    <p class="mt-0.5 text-[10px] uppercase tracking-[0.12em]" style="color: var(--adm-faint)">Administrator</p>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="adm-icon-btn !h-8 !w-8 !rounded-full" title="Sign out" aria-label="Sign out">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3-3H9m9 0l-3-3m3 3l-3 3"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="adm-main">
        <header class="adm-topbar">
            <div class="flex min-w-0 items-center gap-3">
                <button type="button" data-sidebar-toggle class="adm-icon-btn lg:hidden" aria-label="Open menu">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                </button>
                <div class="hidden items-center gap-2 text-[11px] uppercase tracking-[0.16em] sm:flex" style="color: var(--adm-faint)">
                    <span>Admin</span>
                    <span>/</span>
                    <span style="color: var(--adm-muted)">@yield('page-title', 'Properties')</span>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <button type="button" id="admin-theme-toggle" class="adm-icon-btn" aria-label="Toggle light and dark mode" title="Toggle light and dark mode">
                    <svg class="adm-theme-moon h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 15a9.72 9.72 0 01-3.75.75 9.75 9.75 0 01-9.75-9.75c0-1.33.27-2.6.75-3.75A9.75 9.75 0 003 11.25C3 16.64 7.36 21 12.75 21A9.75 9.75 0 0021.75 15z"/></svg>
                    <svg class="adm-theme-sun h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.36.39l-1.59 1.59M21 12h-2.25m-.39 6.36l-1.59-1.59M12 18.75V21m-4.77-4.23l-1.59 1.59M5.25 12H3m4.23-4.77L5.64 5.64M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                </button>
                <span class="hidden text-xs md:inline" style="color: var(--adm-faint)">{{ auth()->user()->name ?? '' }}</span>
                <span class="adm-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
            </div>
        </header>

        <main class="adm-content">
            @if(session('success'))
                <div class="adm-alert adm-alert-success" role="status">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="adm-alert adm-alert-danger" role="alert">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="adm-alert adm-alert-danger" role="alert">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <p class="font-semibold">Please correct the highlighted details.</p>
                        <ul class="mt-1 list-inside list-disc space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
