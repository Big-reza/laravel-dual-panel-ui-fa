@extends('panel.layouts.auth')

@section('title', 'تعیین رمز عبور جدید')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_password-reset.css') }}">
@endpush

@section('content')
    <span class="auth-badge">رمز جدید</span>
    <h2 class="auth-title">تعیین رمز عبور جدید</h2>
    <p class="auth-subtitle">رمز عبور جدید خود را وارد کنید و برای امنیت بیشتر، تکرار آن را هم بنویسید.</p>

    <form class="auth-form reset-form" novalidate>
        <div class="form-group">
            <label class="form-label" for="user-reset-password">رمز عبور جدید</label>
            <div class="input-wrap has-toggle">
                <span class="input-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="11" width="16" height="10" rx="2"/>
                        <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                    </svg>
                </span>
                <input class="form-input" type="password" id="user-reset-password" name="password" placeholder="حداقل ۸ کاراکتر" autocomplete="new-password">
                <button type="button" class="password-toggle" data-password-toggle="#user-reset-password" aria-label="نمایش رمز عبور">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="user-reset-password-confirm">تکرار رمز عبور جدید</label>
            <div class="input-wrap has-toggle">
                <span class="input-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="11" width="16" height="10" rx="2"/>
                        <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                    </svg>
                </span>
                <input class="form-input" type="password" id="user-reset-password-confirm" name="password_confirmation" placeholder="تکرار رمز عبور جدید" autocomplete="new-password">
                <button type="button" class="password-toggle" data-password-toggle="#user-reset-password-confirm" aria-label="نمایش رمز عبور">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
            <p class="form-hint">رمز عبور باید حداقل ۸ کاراکتر و شامل حرف و عدد باشد.</p>
        </div>

        <a href="{{ route('panel.login') }}" class="btn btn-primary btn-block">ذخیره رمز عبور جدید</a>
    </form>

    <p class="reset-back">
        <a href="{{ route('panel.login') }}">بازگشت به صفحه ورود</a>
    </p>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/user_login.js') }}" defer></script>
@endpush
