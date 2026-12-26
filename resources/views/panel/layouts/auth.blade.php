<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ورود به حساب کاربری')</title>

    <link rel="stylesheet" href="{{ asset('assets_front_end/fonts/fonts.css') }}">

    <!-- Shared users auth styles -->
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_auth.css') }}">

    <!-- Page specific styles -->
    @stack('styles')
</head>
<body class="users-auth">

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
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </span>
                <span class="auth-brand-text">
                    <strong>پنل کاربری</strong>
                    <small>فروشگاه آنلاین</small>
                </span>
            </a>

            <a href="{{ route('admin.login') }}" class="auth-alt-link">
                ورود به پنل مدیریت
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M11 18l-6-6 6-6"/>
                </svg>
            </a>
        </header>

        <main class="auth-main">
            <div class="auth-card">
                @yield('content')
            </div>

            <ul class="auth-highlights" aria-label="امکانات پنل کاربری">
                <li>پیگیری لحظه‌ای سفارش‌ها</li>
                <li>تاریخچه خرید و علاقه‌مندی‌ها</li>
                <li>ورود و ثبت‌نام سریع با شماره موبایل</li>
            </ul>

            <p class="auth-footnote">ظاهر آماده است؛ اتصال به بک‌اند بعداً انجام می‌شود.</p>
        </main>

        <footer class="auth-footer">
            <span>&copy; ۲۰۲۶ · پنل کاربری</span>
        </footer>
    </div>

    {{-- Page specific scripts --}}
    @stack('scripts')
</body>
</html>
