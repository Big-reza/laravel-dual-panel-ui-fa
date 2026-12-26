@extends('panel.layouts.auth')

@section('title', 'ثبت‌نام در فروشگاه')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_register.css') }}">
@endpush

@section('content')
    <span class="auth-badge">ثبت‌نام کاربر</span>
    <h2 class="auth-title">ثبت‌نام در فروشگاه</h2>
    <p class="auth-subtitle">اطلاعات خود را وارد کنید و حساب کاربری بسازید.</p>

    <form class="auth-form register-form" novalidate>
        <div class="form-group">
            <label class="form-label" for="user-register-name">نام و نام خانوادگی</label>
            <div class="input-wrap">
                <span class="input-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </span>
                <input class="form-input" type="text" id="user-register-name" name="name" placeholder="مثلاً: علی رضایی" autocomplete="name">
            </div>
        </div>

        <div class="register-row">
            <div class="form-group">
                <label class="form-label" for="user-register-mobile">شماره موبایل</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="6" y="2" width="12" height="20" rx="2.5"/>
                            <path d="M11 18h2"/>
                        </svg>
                    </span>
                    <input class="form-input" type="tel" id="user-register-mobile" name="mobile" placeholder="09123456789" autocomplete="tel">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="user-register-email">ایمیل (اختیاری)</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path d="M22 6l-10 7L2 6"/>
                        </svg>
                    </span>
                    <input class="form-input" type="email" id="user-register-email" name="email" placeholder="example@shop.test" autocomplete="email">
                </div>
            </div>
        </div>

        <div class="register-row">
            <div class="form-group">
                <label class="form-label" for="user-register-password">رمز عبور</label>
                <div class="input-wrap has-toggle">
                    <span class="input-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="11" width="16" height="10" rx="2"/>
                            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                        </svg>
                    </span>
                    <input class="form-input" type="password" id="user-register-password" name="password" placeholder="••••••••" autocomplete="new-password" data-password-input>
                    <button type="button" class="password-toggle" data-password-toggle="#user-register-password" aria-label="نمایش رمز عبور">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="user-register-password-confirm">تکرار رمز عبور</label>
                <div class="input-wrap has-toggle">
                    <span class="input-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="11" width="16" height="10" rx="2"/>
                            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                        </svg>
                    </span>
                    <input class="form-input" type="password" id="user-register-password-confirm" name="password_confirmation" placeholder="••••••••" autocomplete="new-password" data-password-confirm>
                    <button type="button" class="password-toggle" data-password-toggle="#user-register-password-confirm" aria-label="نمایش رمز عبور">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="strength" data-strength data-score="0">
            <div class="strength-bars">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
            </div>
            <span class="strength-text" data-strength-text>قدرت رمز عبور</span>
        </div>
        <p class="match-hint" data-match-hint></p>

        <label class="checkbox">
            <input type="checkbox" name="terms">
            <span>با <a href="#">قوانین و مقررات</a> فروشگاه موافقم.</span>
        </label>

        <button type="button" class="btn btn-primary btn-block">ایجاد حساب کاربری</button>
    </form>

    <a href="{{ route('panel.register.mobile') }}" class="register-mobile-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="6" y="2" width="12" height="20" rx="2.5"/>
            <path d="M11 18h2"/>
        </svg>
        ثبت‌نام سریع با شماره موبایل
    </a>

    <p class="auth-switch">
        قبلاً ثبت‌نام کرده‌اید؟
        <a href="{{ route('panel.login') }}">وارد شوید</a>
    </p>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/user_register.js') }}" defer></script>
@endpush
