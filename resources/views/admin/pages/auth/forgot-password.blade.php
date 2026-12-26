@extends('admin.layouts.auth')

@section('title', 'فراموشی رمز عبور مدیر')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_password-reset.css') }}">
@endpush

@section('content')
    <span class="auth-badge">بازیابی رمز مدیر</span>
    <h2 class="auth-title">رمز عبور را فراموش کرده‌اید؟</h2>
    <p class="auth-subtitle">ایمیل حساب مدیریتی خود را وارد کنید تا لینک بازیابی برای شما ارسال شود.</p>

    <form class="auth-form reset-form" method="get" action="{{ route('admin.login.reset') }}">
        <div class="form-group">
            <label class="form-label" for="admin-forgot-email">ایمیل مدیر</label>
            <div class="input-wrap">
                <span class="input-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <path d="M22 6l-10 7L2 6"/>
                    </svg>
                </span>
                <input class="form-input" type="email" id="admin-forgot-email" name="email" placeholder="admin@shop.test" autocomplete="username">
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            ارسال لینک بازیابی
        </button>
    </form>

    <ul class="reset-help-list">
        <li>لینک بازیابی فقط برای ایمیل مدیر اصلی فروشگاه ارسال می‌شود.</li>
        <li>در صورت نداشتن دسترسی به ایمیل، با مدیر سرور تماس بگیرید.</li>
    </ul>

    <p class="reset-back">
        رمز عبور را به یاد آوردید؟
        <a href="{{ route('admin.login') }}">بازگشت به ورود مدیر</a>
    </p>
@endsection
