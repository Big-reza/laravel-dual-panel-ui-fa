@extends('panel.layouts.auth')

@section('title', 'فراموشی رمز عبور')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_password-reset.css') }}">
@endpush

@section('content')
    <span class="auth-badge">بازیابی رمز</span>
    <h2 class="auth-title">رمز عبور را فراموش کرده‌اید؟</h2>
    <p class="auth-subtitle">ایمیل یا شماره موبایل خود را وارد کنید تا لینک بازیابی برای شما ارسال شود.</p>

    <form class="auth-form reset-form" method="get" action="{{ route('panel.login.reset') }}">
        <div class="form-group">
            <label class="form-label" for="user-forgot-email">ایمیل یا شماره موبایل</label>
            <div class="input-wrap">
                <span class="input-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <path d="M22 6l-10 7L2 6"/>
                    </svg>
                </span>
                <input class="form-input" type="text" id="user-forgot-email" name="identifier" placeholder="example@shop.test" autocomplete="username">
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            ارسال لینک بازیابی
        </button>
    </form>

    <ul class="reset-help-list">
        <li>لینک بازیابی فقط برای ایمیل یا شماره موبایل ثبت‌شده ارسال می‌شود.</li>
        <li>اعتبار لینک بازیابی محدود است؛ در صورت انقضا دوباره درخواست دهید.</li>
    </ul>

    <p class="reset-back">
        رمز عبور را به یاد آوردید؟
        <a href="{{ route('panel.login') }}">بازگشت به ورود</a>
    </p>
@endsection
