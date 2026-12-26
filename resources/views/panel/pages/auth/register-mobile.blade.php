@extends('panel.layouts.auth')

@section('title', 'ثبت‌نام با شماره موبایل')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_register-mobile.css') }}">
@endpush

@section('content')
    <span class="auth-badge">ثبت‌نام با موبایل</span>
    <h2 class="auth-title">ثبت‌نام با شماره موبایل</h2>
    <p class="auth-subtitle">شماره موبایل خود را وارد کنید تا کد تأیید ثبت‌نام برای شما ارسال شود.</p>

    <ol class="register-steps">
        <li class="is-active"><span>۱</span> ورود شماره</li>
        <li><span>۲</span> تأیید کد</li>
        <li><span>۳</span> تکمیل حساب</li>
    </ol>

    <form class="auth-form register-mobile-form" action="{{ route('panel.register.code') }}" method="get">
        <div class="form-group">
            <label class="form-label" for="user-register-mobile-phone">شماره موبایل</label>
            <div class="input-wrap phone-input">
                <span class="input-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="6" y="2" width="12" height="20" rx="2.5"/>
                        <path d="M11 18h2"/>
                    </svg>
                </span>
                <input class="form-input" type="tel" id="user-register-mobile-phone" name="mobile" inputmode="numeric" maxlength="11" placeholder="9123456789" autocomplete="tel" required pattern="(09|۰۹)[0-9۰-۹]{9}" title="شماره ۱۱ رقمی که با ۰۹ شروع شود">
                <span class="phone-prefix">+98</span>
            </div>
            <p class="form-hint">شماره موبایل باید ۱۱ رقم و با ۰۹ شروع شود.</p>
            <p class="form-error" data-register-mobile-error>شماره موبایل معتبر نیست. دوباره بررسی کنید.</p>
        </div>

        <div class="register-mobile-note">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 8h.01M11 12h1v4h1"/>
            </svg>
            <span>پس از وارد کردن شماره، کد ۶ رقمی برای تأیید ثبت‌نام پیامک می‌شود.</span>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            دریافت کد ثبت‌نام
        </button>
    </form>

    <div class="register-mobile-actions">
        <p class="auth-switch">
            می‌خواهید با ایمیل ثبت‌نام کنید؟
            <a href="{{ route('panel.register') }}">ثبت‌نام با ایمیل</a>
        </p>
        <p class="auth-switch">
            قبلاً ثبت‌نام کرده‌اید؟
            <a href="{{ route('panel.login') }}">وارد شوید</a>
        </p>
    </div>
@endsection

@push('scripts')
@endpush
