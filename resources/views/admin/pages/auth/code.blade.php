@extends('admin.layouts.auth')

@section('title', 'کد تأیید ورود')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_code.css') }}">
@endpush

@section('content')
    <span class="auth-badge">تأیید شماره موبایل</span>
    <h2 class="auth-title">کد تأیید را وارد کنید</h2>
    <p class="auth-subtitle">کد ۶ رقمی ارسال‌شده به شماره موبایل <strong>۰۹۱۲ *** ****</strong> را وارد کنید.</p>

    <form class="auth-form code-form" novalidate>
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

        <button type="button" class="btn btn-primary btn-block" data-code-submit disabled>تأیید و ورود</button>
    </form>

    <div class="code-actions">
        <a href="{{ route('admin.login.mobile') }}" class="link-muted">تغییر شماره موبایل</a>
        <a href="{{ route('admin.login') }}" class="link-muted">ورود با ایمیل و رمز عبور</a>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_code.js') }}" defer></script>
@endpush
