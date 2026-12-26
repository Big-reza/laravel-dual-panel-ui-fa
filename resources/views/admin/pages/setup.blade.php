@extends('admin.layouts.auth')

@section('title', 'راه‌اندازی اولیه فروشگاه')
@section('body_class', 'admin-auth setup-page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_setup.css') }}">
@endpush

@section('content')
    <div class="setup-wizard" data-setup-wizard>

        {{-- Wizard header --}}
        <header class="setup-head">
            <span class="auth-badge">راه‌اندازی اولیه</span>
            <h2 class="auth-title">به فروشگاه خوش آمدید</h2>
            <p class="auth-subtitle">برای شروع کار، مراحل کوتاه زیر را کامل کنید.</p>
        </header>

        {{-- Progress bar --}}
        <div class="setup-progress" aria-hidden="true">
            <div class="setup-progress-bar" data-setup-progress></div>
        </div>

        {{-- Step indicators --}}
        <ol class="setup-steps">
            <li class="setup-step is-active" data-setup-indicator="1">
                <span class="setup-step-dot">۱</span>
                <span class="setup-step-label">شروع</span>
            </li>
            <li class="setup-step" data-setup-indicator="2">
                <span class="setup-step-dot">۲</span>
                <span class="setup-step-label">فروشگاه</span>
            </li>
            <li class="setup-step" data-setup-indicator="3">
                <span class="setup-step-dot">۳</span>
                <span class="setup-step-label">حساب مدیر</span>
            </li>
            <li class="setup-step" data-setup-indicator="4">
                <span class="setup-step-dot">۴</span>
                <span class="setup-step-label">پایان</span>
            </li>
        </ol>

        <div class="setup-panels">

            {{-- Step 1: Requirements --}}
            <section class="setup-panel is-active" data-setup-panel="1">
                <h3 class="setup-panel-title">پیش از شروع</h3>
                <p class="setup-panel-text">مطمئن شوید سرور شما آماده نصب است.</p>

                <ul class="setup-checks">
                    <li>
                        <span class="setup-check-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12l5 5 9-10"/>
                            </svg>
                        </span>
                        <span class="setup-check-text">
                            <strong>نسخه PHP</strong>
                            <small>PHP 8.5 یا بالاتر</small>
                        </span>
                    </li>
                    <li>
                        <span class="setup-check-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12l5 5 9-10"/>
                            </svg>
                        </span>
                        <span class="setup-check-text">
                            <strong>افزونه‌های ضروری</strong>
                            <small>PDO، Mbstring و OpenSSL</small>
                        </span>
                    </li>
                    <li>
                        <span class="setup-check-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12l5 5 9-10"/>
                            </svg>
                        </span>
                        <span class="setup-check-text">
                            <strong>دسترسی نوشتن</strong>
                            <small>پوشه‌های storage و .env</small>
                        </span>
                    </li>
                </ul>

                <div class="setup-actions">
                    <button type="button" class="btn btn-primary" data-setup-next>
                        شروع راه‌اندازی
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 12H5M11 18l-6-6 6-6"/>
                        </svg>
                    </button>
                </div>
            </section>

            {{-- Step 2: Store information --}}
            <section class="setup-panel" data-setup-panel="2">
                <h3 class="setup-panel-title">اطلاعات فروشگاه</h3>
                <p class="setup-panel-text">این اطلاعات در بخش‌های مختلف سایت نمایش داده می‌شود.</p>

                <div class="form-group">
                    <label class="form-label" for="setup-store-name">نام فروشگاه</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9l1.5-5h15L21 9"/>
                                <path d="M4 9v11h16V9"/>
                                <path d="M9 20v-6h6v6"/>
                            </svg>
                        </span>
                        <input class="form-input" type="text" id="setup-store-name" name="store_name" placeholder="مثلاً: فروشگاه من">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="setup-store-url">نشانی سایت</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>
                            </svg>
                        </span>
                        <input class="form-input" type="url" id="setup-store-url" name="store_url" placeholder="https://shop.test" dir="ltr">
                    </div>
                </div>

                <div class="setup-row">
                    <div class="form-group">
                        <label class="form-label" for="setup-store-email">ایمیل پشتیبانی</label>
                        <div class="input-wrap">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                                    <path d="M22 6l-10 7L2 6"/>
                                </svg>
                            </span>
                            <input class="form-input" type="email" id="setup-store-email" name="support_email" placeholder="support@shop.test" dir="ltr">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="setup-store-phone">شماره تماس</label>
                        <div class="input-wrap">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.1-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.7a2 2 0 0 1-.5 2.1L8 9.7a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.5 2.7.6a2 2 0 0 1 1.7 2z"/>
                                </svg>
                            </span>
                            <input class="form-input" type="tel" id="setup-store-phone" name="support_phone" placeholder="02112345678" dir="ltr">
                        </div>
                    </div>
                </div>

                <div class="setup-actions">
                    <button type="button" class="btn btn-outline" data-setup-back>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M13 6l6 6-6 6"/>
                        </svg>
                        قبلی
                    </button>
                    <button type="button" class="btn btn-primary" data-setup-next>
                        مرحله بعد
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 12H5M11 18l-6-6 6-6"/>
                        </svg>
                    </button>
                </div>
            </section>

            {{-- Step 3: Admin account --}}
            <section class="setup-panel" data-setup-panel="3">
                <h3 class="setup-panel-title">حساب مدیر</h3>
                <p class="setup-panel-text">این حساب برای ورود به پنل مدیریت استفاده می‌شود.</p>

                <div class="form-group">
                    <label class="form-label" for="setup-admin-name">نام و نام خانوادگی</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </span>
                        <input class="form-input" type="text" id="setup-admin-name" name="admin_name" placeholder="مثلاً: علی رضایی" autocomplete="name">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="setup-admin-email">ایمیل مدیر</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="4" width="20" height="16" rx="2"/>
                                <path d="M22 6l-10 7L2 6"/>
                            </svg>
                        </span>
                        <input class="form-input" type="email" id="setup-admin-email" name="admin_email" placeholder="admin@shop.test" autocomplete="email" dir="ltr">
                    </div>
                </div>

                <div class="setup-row">
                    <div class="form-group">
                        <label class="form-label" for="setup-admin-password">رمز عبور</label>
                        <div class="input-wrap has-toggle">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="4" y="11" width="16" height="10" rx="2"/>
                                    <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                                </svg>
                            </span>
                            <input class="form-input" type="password" id="setup-admin-password" name="admin_password" placeholder="••••••••" autocomplete="new-password">
                            <button type="button" class="password-toggle" data-password-toggle="#setup-admin-password" aria-label="نمایش رمز عبور">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="setup-admin-password-confirm">تکرار رمز عبور</label>
                        <div class="input-wrap has-toggle">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="4" y="11" width="16" height="10" rx="2"/>
                                    <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                                </svg>
                            </span>
                            <input class="form-input" type="password" id="setup-admin-password-confirm" name="admin_password_confirmation" placeholder="••••••••" autocomplete="new-password">
                            <button type="button" class="password-toggle" data-password-toggle="#setup-admin-password-confirm" aria-label="نمایش رمز عبور">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <p class="setup-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v5M12 16h.01"/>
                    </svg>
                    رمز عبور را در جای امن نگه دارید. بعد از پایان راه‌اندازی، صفحه /setup غیرفعال می‌شود.
                </p>

                <div class="setup-actions">
                    <button type="button" class="btn btn-outline" data-setup-back>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M13 6l6 6-6 6"/>
                        </svg>
                        قبلی
                    </button>
                    <button type="button" class="btn btn-primary" data-setup-next>
                        پایان راه‌اندازی
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12l5 5 9-10"/>
                        </svg>
                    </button>
                </div>
            </section>

            {{-- Step 4: Done --}}
            <section class="setup-panel" data-setup-panel="4">
                <div class="setup-done">
                    <span class="setup-done-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12l5 5 9-10"/>
                        </svg>
                    </span>
                    <h3 class="setup-panel-title">راه‌اندازی کامل شد</h3>
                    <p class="setup-panel-text">فروشگاه شما آماده است. حالا می‌توانید وارد پنل مدیریت شوید.</p>
                </div>

                <ul class="setup-checks setup-checks--compact">
                    <li>
                        <span class="setup-check-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12l5 5 9-10"/>
                            </svg>
                        </span>
                        <span class="setup-check-text">
                            <strong>اطلاعات فروشگاه</strong>
                            <small>ذخیره شد</small>
                        </span>
                    </li>
                    <li>
                        <span class="setup-check-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12l5 5 9-10"/>
                            </svg>
                        </span>
                        <span class="setup-check-text">
                            <strong>حساب مدیر</strong>
                            <small>ساخته شد</small>
                        </span>
                    </li>
                </ul>

                <div class="setup-actions">
                    <a href="{{ route('admin.login') }}" class="btn btn-primary">
                        ورود به پنل مدیریت
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 12H5M11 18l-6-6 6-6"/>
                        </svg>
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline">بازگشت به صفحه اصلی</a>
                </div>
            </section>
        </div>

        <p class="setup-counter" data-setup-counter>مرحله ۱ از ۴</p>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_setup.js') }}" defer></script>
@endpush
