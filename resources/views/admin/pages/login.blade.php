<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex,nofollow">
    <title>Sign In · Spring Realty Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('fav.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    <script>
        if (document.cookie.split('; ').includes('admin-theme=light')) {
            document.documentElement.classList.add('theme-light');
        }
    </script>
</head>
<body class="adm-body">
    <main class="flex min-h-screen items-center justify-center px-5 py-10">
        <div class="w-full max-w-[430px]">
            <div class="mb-7 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3 no-underline">
                    <span class="adm-brand-mark">SR</span>
                    <span>
                        <span class="block text-sm font-bold" style="color: var(--adm-ink)">Spring Realty</span>
                        <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-[0.16em]" style="color: var(--adm-faint)">Admin workspace</span>
                    </span>
                </a>
                <button type="button" id="admin-theme-toggle" class="adm-icon-btn" aria-label="Toggle light and dark mode" title="Toggle light and dark mode">
                    <svg class="adm-theme-moon h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 15a9.72 9.72 0 01-3.75.75 9.75 9.75 0 01-9.75-9.75c0-1.33.27-2.6.75-3.75A9.75 9.75 0 003 11.25C3 16.64 7.36 21 12.75 21A9.75 9.75 0 0021.75 15z"/></svg>
                    <svg class="adm-theme-sun h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.36.39l-1.59 1.59M21 12h-2.25m-.39 6.36l-1.59-1.59M12 18.75V21m-4.77-4.23l-1.59 1.59M5.25 12H3m4.23-4.77L5.64 5.64M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                </button>
            </div>

            <div class="adm-card !rounded-[1.6rem] p-7 sm:p-8">
                <span class="adm-eyebrow">Welcome back</span>
                <h1 class="adm-page-title !text-[2.15rem]">Sign in to manage<br>Spring Realty.</h1>
                <p class="adm-page-subtitle mb-7">Use the Google account or email attached to your administrator profile.</p>

                @if(session('error'))
                    <div class="adm-alert adm-alert-danger">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="adm-alert adm-alert-danger">{{ $errors->first() }}</div>
                @endif

                <a href="{{ route('admin.auth.google') }}" class="adm-btn adm-btn-secondary !w-full !min-h-[3rem]">
                    <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                    </svg>
                    Continue with Google
                </a>

                <div class="my-6 flex items-center gap-4">
                    <span class="adm-divider flex-1"></span>
                    <span class="text-[10px] font-semibold uppercase tracking-[0.18em]" style="color: var(--adm-faint)">or email</span>
                    <span class="adm-divider flex-1"></span>
                </div>

                <form method="POST" action="{{ route('admin.login') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="adm-label">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="adm-input" placeholder="you@example.com">
                    </div>
                    <div>
                        <label for="password" class="adm-label">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password" class="adm-input" placeholder="Enter your password">
                    </div>
                    <label class="adm-check">
                        <input type="checkbox" name="remember" value="1" id="remember">
                        Keep me signed in on this device
                    </label>
                    <button type="submit" class="adm-btn adm-btn-primary !w-full !min-h-[3rem]">Sign In</button>
                </form>
            </div>

            <p class="mt-6 text-center text-xs">
                <a href="{{ route('home') }}" style="color: var(--adm-muted)">← Back to Spring Realty</a>
            </p>
        </div>
    </main>
</body>
</html>
