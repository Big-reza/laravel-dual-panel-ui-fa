@extends('panel.layouts.panel')

@section('title', 'ویرایش حساب')
@section('page-title', 'ویرایش حساب')
@section('page-subtitle', 'اطلاعات حساب کاربری شما')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_profile.css') }}">
@endpush

@section('content')
    @php
        // Signed-in user data when available, with sample fallbacks for the preview
        $panelUser = auth()->user();
        $userName = data_get($panelUser, 'name') ?: 'کاربر مهمان';
        $userMobile = data_get($panelUser, 'mobile') ?: data_get($panelUser, 'phone') ?: '۰۹۱۲۳۴۵۶۷۸۹';
        $userEmail = data_get($panelUser, 'email') ?: '';
        $userInitial = mb_substr($userName, 0, 1);
    @endphp

    <div class="page-head">
        <div>
            <h1 class="page-title">ویرایش حساب</h1>
            <p class="page-subtitle">اطلاعات شخصی و رمز عبور خود را به‌روز کنید</p>
        </div>
        <span class="badge badge-users">حساب فعال</span>
    </div>

    <div class="profile-layout">
        <div class="profile-main">
            <section class="card form-card">
                <header class="card-head">
                    <h2>اطلاعات شخصی</h2>
                </header>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="profile-name">نام و نام خانوادگی</label>
                        <input type="text" class="form-input" id="profile-name" value="{{ $userName }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="profile-phone">شماره موبایل</label>
                        <input type="tel" class="form-input" id="profile-phone" value="{{ $userMobile }}" dir="ltr" disabled>
                        <span class="form-hint">شماره موبایل قابل ویرایش نیست.</span>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="profile-national">کد ملی</label>
                        <input type="text" class="form-input" id="profile-national" value="۰۰۱۲۳۴۵۷۸۹" dir="ltr" disabled>
                        <span class="form-hint">کد ملی فقط یک بار قابل ثبت است و بعد از ثبت تغییر نمی‌کند.</span>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="profile-email">ایمیل</label>
                        <input type="email" class="form-input" id="profile-email" value="{{ $userEmail }}" placeholder="name@shop.test" dir="ltr">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="profile-birth">تاریخ تولد</label>
                        <input type="text" class="form-input" id="profile-birth" placeholder="۱۳۷۰/۰۱/۰۱" dir="ltr">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="profile-postal">کد پستی</label>
                        <input type="text" class="form-input" id="profile-postal" placeholder="۱۰ رقمی" dir="ltr">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="profile-city">شهر</label>
                        <input type="text" class="form-input" id="profile-city" placeholder="تهران">
                    </div>

                    <div class="form-group is-full">
                        <label class="form-label" for="profile-address">آدرس</label>
                        <textarea class="form-textarea" id="profile-address" placeholder="آدرس کامل خود را وارد کنید"></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-primary" data-toast="اطلاعات حساب ذخیره شد (فقط ظاهر)">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12l5 5L20 7"/>
                        </svg>
                        ذخیره تغییرات
                    </button>
                    <a href="{{ route('panel.dashboard') }}" class="btn btn-outline">انصراف</a>
                </div>
            </section>

            <section class="card form-card">
                <header class="card-head">
                    <h2>تغییر رمز عبور</h2>
                </header>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="profile-password">رمز عبور جدید</label>
                        <div class="input-wrap has-toggle">
                            <input type="password" class="form-input" id="profile-password" placeholder="حداقل ۸ کاراکتر" dir="ltr" autocomplete="new-password">
                            <button type="button" class="password-toggle" data-password-toggle="#profile-password" aria-label="نمایش رمز عبور">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="profile-password-confirm">تکرار رمز عبور جدید</label>
                        <div class="input-wrap has-toggle">
                            <input type="password" class="form-input" id="profile-password-confirm" placeholder="تکرار رمز عبور" dir="ltr" autocomplete="new-password">
                            <button type="button" class="password-toggle" data-password-toggle="#profile-password-confirm" aria-label="نمایش رمز عبور">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                        <span class="form-hint">برای امنیت بیشتر، رمز جدید حداقل ۸ کاراکتر باشد.</span>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-soft" data-toast="رمز عبور تغییر کرد (فقط ظاهر)">تغییر رمز عبور</button>
                </div>
            </section>
        </div>

        <aside class="profile-side">
            <section class="card profile-summary">
                <div class="profile-cover"></div>
                <div class="profile-avatar-lg">{{ $userInitial }}</div>
                <h2>{{ $userName }}</h2>
                <span class="profile-member">عضو از ۱۴۰۵/۰۳/۱۲</span>

                <ul class="profile-meta">
                    <li>
                        <span class="meta-dot is-ok">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12l5 5L20 7"/>
                            </svg>
                        </span>
                        موبایل تأیید شده
                    </li>
                    <li>
                        <span class="meta-dot is-off">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 6l12 12M18 6L6 18"/>
                            </svg>
                        </span>
                        ایمیل تأیید نشده
                    </li>
                    <li>
                        <span class="meta-dot is-ok">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12l5 5L20 7"/>
                            </svg>
                        </span>
                        حساب فعال
                    </li>
                </ul>

                <div class="profile-mini-stats">
                    <div>
                        <strong>۷</strong>
                        <span>سفارش</span>
                    </div>
                    <div>
                        <strong>۴</strong>
                        <span>تیکت</span>
                    </div>
                    <div>
                        <strong>۴۵۰٬۰۰۰</strong>
                        <span>کیف پول</span>
                    </div>
                </div>

                <a href="{{ route('panel.tickets.create') }}" class="btn btn-outline btn-block">ثبت تیکت جدید</a>
            </section>
        </aside>
    </div>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/user_login.js') }}" defer></script>
@endpush
