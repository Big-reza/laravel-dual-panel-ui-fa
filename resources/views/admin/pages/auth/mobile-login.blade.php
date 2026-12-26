@extends('admin.layouts.auth')

@section('title', 'ورود با شماره موبایل')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_mobile-login.css') }}">
@endpush

@section('content')
    <span class="auth-badge">ورود با موبایل</span>
    <h2 class="auth-title">ورود با شماره موبایل</h2>
    <p class="auth-subtitle">شماره موبایل خود را وارد کنید تا کد تأیید ۶ رقمی برای شما ارسال شود.</p>

    <form class="auth-form mobile-login-form" action="{{ route('admin.login.code') }}" method="get">
        <div class="form-group">
            <label class="form-label" for="admin-mobile">شماره موبایل</label>
            <div class="input-wrap phone-input">
                <span class="input-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="6" y="2" width="12" height="20" rx="2.5"/>
                        <path d="M11 18h2"/>
                    </svg>
                </span>
                <input class="form-input" type="tel" id="admin-mobile" name="mobile" inputmode="numeric" maxlength="11" placeholder="9123456789" autocomplete="tel" required pattern="(09|۰۹)[0-9۰-۹]{9}" title="شماره ۱۱ رقمی که با ۰۹ شروع شود">
                <span class="phone-prefix">+98</span>
            </div>
            <p class="form-hint">شماره موبایل باید ۱۱ رقم و با ۰۹ شروع شود.</p>
            <p class="form-error" data-mobile-error>شماره موبایل معتبر نیست. دوباره بررسی کنید.</p>
        </div>

        <div class="mobile-login-note">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 8h.01M11 12h1v4h1"/>
            </svg>
            <span>پس از تأیید شماره، کد ۶ رقمی پیامک می‌شود. برای نمایش ظاهر، دکمه زیر شما را به صفحه کد می‌برد.</span>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            دریافت کد تأیید
        </button>
    </form>

    <div class="mobile-login-actions">
        <p class="auth-switch">
            می‌خواهید با رمز عبور وارد شوید؟
            <a href="{{ route('admin.login') }}">ورود با ایمیل</a>
        </p>
        <p class="auth-switch">
            حساب مدیریت ندارید؟
            <a href="{{ route('admin.register') }}">ثبت‌نام مدیر جدید</a>
        </p>
    </div>
@endsection

@push('scripts')
@endpush
