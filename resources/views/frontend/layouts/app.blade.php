<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'فروشگاه آنلاین')</title>

    <link rel="stylesheet" href="{{ asset('assets_front_end/fonts/fonts.css') }}">

    <!-- Shared front-end styles -->
    <link rel="stylesheet" href="{{ asset('assets_front_end/css/home.css') }}">

    <!-- Page specific styles -->
    @stack('styles')
</head>
<body class="home-page">

    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="site-brand">
                <span class="brand-logo">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"/>
                        <path d="M3 6h18"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                </span>
                <span>
                    <strong>فروشگاه من</strong>
                    <small>ظاهر آماده فروشگاه</small>
                </span>
            </a>

            <nav class="site-nav" data-site-nav>
                <a href="#home">خانه</a>
                <a href="#features">امکانات</a>
                <a href="#panels">پنل‌ها</a>
                <a href="{{ route('admin.login') }}">پنل مدیریت</a>
                <a href="{{ route('panel.login') }}">پنل کاربری</a>
            </nav>

            <div class="header-actions">
                <a href="{{ route('admin.login') }}" class="btn btn-outline btn-sm">ورود مدیر</a>
                <a href="{{ route('panel.login') }}" class="btn btn-primary btn-sm">ورود کاربر</a>
            </div>

            <button type="button" class="nav-toggle" data-nav-toggle aria-label="باز و بسته کردن منو" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </header>

    @yield('content')

    <footer class="site-footer">
        <div class="container footer-inner">
            <span>&copy; ۲۰۲۶ · فروشگاه من · ظاهر آماده برای اتصال به بک‌اند</span>
            <div class="footer-links">
                <a href="{{ route('admin.login') }}">پنل مدیریت</a>
                <a href="{{ route('panel.login') }}">پنل کاربری</a>
                <a href="{{ route('admin.contacts') }}">بخش کانتکت ادمین</a>
            </div>
        </div>
    </footer>

    {{-- Page specific scripts --}}
    @stack('scripts')
</body>
</html>
