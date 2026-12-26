@extends('admin.layouts.auth')

@section('title', 'تعیین رمز عبور جدید مدیر')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_password-reset.css') }}">
@endpush

@section('content')
    <span class="auth-badge">رمز جدید</span>
    <h2 class="auth-title">تعیین رمز عبور جدید</h2>
    <p class="auth-subtitle">برای حساب مدیریتی خود یک رمز عبور قوی انتخاب کنید.</p>

    <form class="auth-form reset-form" novalidate>
        <div class="form-group">
            <label class="form-label" for="admin-reset-password">رمز عبور جدید</label>
            <div class="input-wrap has-toggle">
                <span class="input-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="11" width="16" height="10" rx="2"/>
                        <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                    </svg>
                </span>
                <input class="form-input" type="password" id="admin-reset-password" name="password" placeholder="حداقل ۸ کاراکتر" autocomplete="new-password">
                <button type="button" class="password-toggle" data-password-toggle="#admin-reset-password" aria-label="نمایش رمز عبور">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="admin-reset-password-confirm">تکرار رمز عبور جدید</label>
            <div class="input-wrap has-toggle">
                <span class="input-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="11" width="16" height="10" rx="2"/>
                        <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                    </svg>
                </span>
                <input class="form-input" type="password" id="admin-reset-password-confirm" name="password_confirmation" placeholder="تکرار رمز عبور جدید" autocomplete="new-password">
                <button type="button" class="password-toggle" data-password-toggle="#admin-reset-password-confirm" aria-label="نمایش رمز عبور">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
            <p class="form-hint">رمز عبور باید حداقل ۸ کاراکتر و شامل حرف و عدد باشد.</p>
        </div>

        <a href="{{ route('admin.login') }}" class="btn btn-primary btn-block">ذخیره رمز عبور جدید</a>
    </form>

    <p class="reset-back">
        <a href="{{ route('admin.login') }}">بازگشت به صفحه ورود مدیر</a>
    </p>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_login.js') }}" defer></script>
@endpush
