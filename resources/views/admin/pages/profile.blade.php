@extends('admin.layouts.panel')

@section('title', 'حساب کاربری')
@section('page-title', 'حساب کاربری')
@section('page-subtitle', 'اطلاعات و امنیت حساب مدیر')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_profile.css') }}">
@endpush

@section('content')
    @php
        $account = auth()->user();
        $accountName = data_get($account, 'name') ?: 'مدیر سیستم';
        $accountEmail = data_get($account, 'email') ?: 'admin@shop.test';
    @endphp

    <div class="page-head">
        <div>
            <h1 class="page-title">حساب کاربری</h1>
            <p class="page-subtitle">اطلاعات شخصی و رمز عبور حساب مدیر را تغییر دهید</p>
        </div>
        <span class="badge badge-admin">مدیر کل</span>
    </div>

    <div class="profile-layout">
        <div class="profile-main">
            <section class="card form-card">
                <header class="card-head">
                    <h2>اطلاعات حساب</h2>
                    <span class="badge badge-admin">محل اتصال به بک‌اند</span>
                </header>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="admin-name">نام و نام خانوادگی</label>
                        <input type="text" class="form-input" id="admin-name" value="{{ $accountName }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="admin-username">نام کاربری</label>
                        <input type="text" class="form-input" id="admin-username" value="admin" dir="ltr">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="admin-email">ایمیل</label>
                        <input type="email" class="form-input" id="admin-email" value="{{ $accountEmail }}" dir="ltr">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="admin-phone">شماره موبایل</label>
                        <input type="tel" class="form-input" id="admin-phone" value="۰۹۱۲۳۴۵۶۷۸۹" dir="ltr">
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-primary" data-toast="اطلاعات حساب ذخیره شد (فقط ظاهر)">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>
                        ذخیره اطلاعات
                    </button>
                </div>
            </section>

            <section class="card form-card">
                <header class="card-head">
                    <h2>تغییر رمز عبور</h2>
                </header>
                <div class="form-grid">
                    <div class="form-group is-full">
                        <label class="form-label" for="admin-current-password">رمز عبور فعلی</label>
                        <div class="input-wrap has-toggle">
                            <input type="password" class="form-input" id="admin-current-password" placeholder="رمز عبور فعلی" dir="ltr">
                            <button type="button" class="password-toggle" data-password-toggle="#admin-current-password" aria-label="نمایش رمز عبور">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="admin-new-password">رمز عبور جدید</label>
                        <div class="input-wrap has-toggle">
                            <input type="password" class="form-input" id="admin-new-password" placeholder="حداقل ۸ کاراکتر" dir="ltr">
                            <button type="button" class="password-toggle" data-password-toggle="#admin-new-password" aria-label="نمایش رمز عبور">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="admin-new-password-confirm">تکرار رمز جدید</label>
                        <div class="input-wrap has-toggle">
                            <input type="password" class="form-input" id="admin-new-password-confirm" placeholder="تکرار رمز جدید" dir="ltr">
                            <button type="button" class="password-toggle" data-password-toggle="#admin-new-password-confirm" aria-label="نمایش رمز عبور">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-soft" data-toast="رمز عبور تغییر کرد (فقط ظاهر)">تغییر رمز عبور</button>
                </div>
            </section>
        </div>

        <aside class="account-side">
            <section class="card account-summary">
                <span class="account-avatar">{{ mb_substr($accountName, 0, 1) }}</span>
                <strong>{{ $accountName }}</strong>
                <small>مدیر کل فروشگاه</small>

                <div class="account-meta">
                    <div><span>نام کاربری</span><b dir="ltr">admin</b></div>
                    <div><span>آخرین ورود</span><b>۱۴۰۵/۱۰/۰۴ · ۰۹:۱۵</b></div>
                </div>
            </section>

            <section class="card">
                <header class="card-head">
                    <h2>دسترسی‌ها</h2>
                </header>
                <ul class="perm-list">
                    @foreach (['مدیریت کاربران', 'محصولات و دسته‌بندی‌ها', 'سفارش‌ها و فاکتورها', 'محتوای سایت', 'گزارش‌ها', 'تنظیمات سیستم'] as $perm)
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>
                            <span>{{ $perm }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        </aside>
    </div>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_login.js') }}" defer></script>
@endpush
