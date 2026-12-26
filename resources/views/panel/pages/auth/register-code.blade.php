@extends('panel.layouts.auth')

@section('title', 'کد تأیید ثبت‌نام')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_register-code.css') }}">
@endpush

@section('content')
    <span class="auth-badge">تأیید ثبت‌نام</span>
    <h2 class="auth-title">کد تأیید ثبت‌نام</h2>
    <p class="auth-subtitle">کد ۶ رقمی ارسال‌شده به شماره موبایل <strong>۰۹۱۲ *** ****</strong> را وارد کنید.</p>

    <form class="auth-form register-code-form" novalidate>
        <div class="otp-group" data-otp>
            <input class="otp-input" type="text" inputmode="numeric" maxlength="1" aria-label="رقم ۱">
            <input class="otp-input" type="text" inputmode="numeric" maxlength="1" aria-label="رقم ۲">
            <input class="otp-input" type="text" inputmode="numeric" maxlength="1" aria-label="رقم ۳">
            <input class="otp-input" type="text" inputmode="numeric" maxlength="1" aria-label="رقم ۴">
            <input class="otp-input" type="text" inputmode="numeric" maxlength="1" aria-label="رقم ۵">
            <input class="otp-input" type="text" inputmode="numeric" maxlength="1" aria-label="رقم ۶">
        </div>

        <div class="code-meta">
            <span class="code-timer" data-timer-text>ارسال مجدد کد تا <strong>۰۲:۰۰</strong></span>
            <button type="button" class="link-btn" data-resend hidden>ارسال مجدد کد</button>
        </div>

        <div class="register-code-note">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 8h.01M11 12h1v4h1"/>
            </svg>
            <span>پس از تأیید کد، مرحله تکمیل اطلاعات حساب نمایش داده می‌شود.</span>
        </div>

        <button type="button" class="btn btn-primary btn-block" data-code-submit disabled>تأیید و تکمیل ثبت‌نام</button>
    </form>

    <div class="code-actions">
        <a href="{{ route('panel.register.mobile') }}" class="link-muted">تغییر شماره موبایل</a>
        <a href="{{ route('panel.register') }}" class="link-muted">ثبت‌نام با ایمیل</a>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/user_register-code.js') }}" defer></script>
@endpush
