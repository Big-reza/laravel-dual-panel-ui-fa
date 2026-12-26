@extends('panel.layouts.auth')

@section('title', 'ورود به حساب کاربری')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_login.css') }}">
@endpush

@section('content')
    <span class="auth-badge">ورود کاربر</span>
    <h2 class="auth-title">ورود به حساب کاربری</h2>
    <p class="auth-subtitle">ایمیل یا شماره موبایل و رمز عبور خود را وارد کنید.</p>

    <form class="auth-form login-form" novalidate>
        <div class="form-group">
            <label class="form-label" for="user-login-identifier">ایمیل یا شماره موبایل</label>
            <div class="input-wrap">
                <span class="input-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </span>
                <input class="form-input" type="text" id="user-login-identifier" name="identifier" placeholder="example@shop.test" autocomplete="username">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="user-login-password">رمز عبور</label>
            <div class="input-wrap has-toggle">
                <span class="input-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="11" width="16" height="10" rx="2"/>
                        <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                    </svg>
                </span>
                <input class="form-input" type="password" id="user-login-password" name="password" placeholder="••••••••" autocomplete="current-password">
                <button type="button" class="password-toggle" data-password-toggle="#user-login-password" aria-label="نمایش رمز عبور">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="login-options">
            <label class="checkbox">
                <input type="checkbox" name="remember">
                <span>مرا به خاطر بسپار</span>
            </label>
            <a href="{{ route('panel.login.forgot') }}" class="link-muted">رمز عبور را فراموش کرده‌اید؟</a>
        </div>

        <button type="button" class="btn btn-primary btn-block">ورود به حساب کاربری</button>

        <div class="auth-divider"><span>یا</span></div>

        <a href="{{ route('panel.login.mobile') }}" class="btn btn-outline btn-block">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="6" y="2" width="12" height="20" rx="2.5"/>
                <path d="M11 18h2"/>
            </svg>
            ورود با شماره موبایل
        </a>
    </form>

    <p class="auth-switch">
        حساب کاربری ندارید؟
        <a href="{{ route('panel.register') }}">ثبت‌نام در فروشگاه</a>
    </p>

    <div class="login-help-box">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 8h.01M11 12h1v4h1"/>
        </svg>
        <span>با شماره موبایل هم می‌توانید وارد شوید؛ کد تأیید در صفحه بعد وارد می‌شود.</span>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/user_login.js') }}" defer></script>
@endpush
