<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ورود به پنل مدیریت')</title>

    <link rel="stylesheet" href="{{ asset('assets_front_end/fonts/fonts.css') }}">

    <!-- Shared admin auth styles -->
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_auth.css') }}">

    <!-- Page specific styles -->
    @stack('styles')
</head>
<body class="@yield('body_class', 'admin-auth')">

    <div class="auth-shell">
        <div class="auth-decor" aria-hidden="true">
            <span class="auth-orb auth-orb--one"></span>
            <span class="auth-orb auth-orb--two"></span>
            <span class="auth-orb auth-orb--three"></span>
            <span class="auth-grid"></span>
        </div>

        <header class="auth-topbar">
            <a href="{{ route('home') }}" class="auth-brand">
                <span class="brand-logo">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3l7 3v5c0 4.5-2.8 8.2-7 10-4.2-1.8-7-5.5-7-10V6l7-3z"/>
                        <path d="M9.5 12l1.8 1.8 3.4-3.6"/>
                    </svg>
                </span>
                <span class="auth-brand-text">
                    <strong>پنل مدیریت</strong>
                    <small>فروشگاه آنلاین</small>
                </span>
            </a>

            <a href="{{ route('panel.login') }}" class="auth-alt-link">
                ورود به پنل کاربران
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M11 18l-6-6 6-6"/>
                </svg>
            </a>
        </header>

        <main class="auth-main">
            <div class="auth-card">
                @yield('content')
            </div>

            <ul class="auth-highlights" aria-label="امکانات پنل مدیریت">
                <li>مدیریت کاربران و سفارش‌ها</li>
                <li>گزارش‌های لحظه‌ای فروش</li>
                <li>ورود امن با رمز یا کد پیامکی</li>
            </ul>

            <p class="auth-footnote">ظاهر آماده است؛ اتصال به بک‌اند بعداً انجام می‌شود.</p>
        </main>

        <footer class="auth-footer">
            <span>&copy; ۲۰۲۶ · پنل مدیریت</span>
        </footer>
    </div>

    {{-- Page specific scripts --}}
    @stack('scripts')
</body>
</html>
