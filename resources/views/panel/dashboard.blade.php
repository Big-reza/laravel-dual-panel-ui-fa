@extends('panel.layouts.panel')

@section('title', 'داشبورد کاربری')
@section('page-title', 'داشبورد')
@section('page-subtitle', 'خلاصه‌ای از فعالیت حساب شما')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/dashboard.css') }}">
@endpush

@section('content')
    {{-- Welcome banner --}}
    <section class="welcome-card reveal">
        <div class="welcome-text">
            <h2>به پنل کاربری خوش آمدید</h2>
            <p>سفارش‌ها، پیام‌ها و اطلاعات حساب خود را از اینجا مدیریت کنید.</p>
        </div>
        <div class="welcome-actions">
            <a href="{{ route('panel.orders.index') }}" class="btn btn-light">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"/>
                    <path d="M3 6h18"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
                سفارش‌های من
            </a>
            <a href="{{ route('home') }}" class="btn">
                بازگشت به فروشگاه
            </a>
        </div>
    </section>

    {{-- Stat cards --}}
    <div class="stats-grid">
        <div class="stat-card reveal">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"/>
                    <path d="M3 6h18"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>سفارش‌های فعال</small>
                <strong>۲</strong>
                <span>در حال پردازش</span>
            </span>
        </div>

        <div class="stat-card reveal">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12l5 5L20 7"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>سفارش‌های تکمیل‌شده</small>
                <strong>۸</strong>
                <span>تحویل موفق</span>
            </span>
        </div>

        <div class="stat-card reveal">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>پیام‌های من</small>
                <strong>۳</strong>
                <span>۱ پیام خوانده‌نشده</span>
            </span>
        </div>

        <div class="stat-card reveal">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3l2.7 5.5 6.1.9-4.4 4.3 1 6-5.4-2.8-5.4 2.8 1-6-4.4-4.3 6.1-.9L12 3z"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>امتیاز باشگاه مشتریان</small>
                <strong>۲۴۰</strong>
                <span>قابل استفاده در خرید بعدی</span>
            </span>
        </div>
    </div>

    {{-- Orders + quick links --}}
    <div class="dashboard-grid">
        <section class="card dashboard-card reveal">
            <header class="card-head">
                <h2>سفارش‌های اخیر</h2>
                <span class="badge badge-users">آماده اتصال به دیتا</span>
            </header>
            <div class="empty-state orders-empty">
                <span class="empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"/>
                        <path d="M3 6h18"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                </span>
                <strong>هنوز سفارشی ثبت نشده است</strong>
                <span>پس از اتصال به دیتابیس، سفارش‌های شما در این جدول نمایش داده می‌شوند.</span>
            </div>
        </section>

        <aside class="card dashboard-card reveal">
            <header class="card-head">
                <h2>دسترسی سریع</h2>
            </header>
            <ul class="quick-links">
                <li>
                    <a href="{{ route('panel.orders.index') }}">
                        <span class="quick-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"/>
                                <path d="M3 6h18"/>
                                <path d="M16 10a4 4 0 0 1-8 0"/>
                            </svg>
                        </span>
                        سفارش‌های من
                        <svg class="quick-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 18l-6-6 6-6"/>
                        </svg>
                    </a>
                </li>
                <li>
                    <a href="{{ route('panel.favorites') }}">
                        <span class="quick-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21.2l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.8z"/>
                            </svg>
                        </span>
                        علاقه‌مندی‌ها
                        <svg class="quick-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 18l-6-6 6-6"/>
                        </svg>
                    </a>
                </li>
                <li>
                    <a href="{{ route('panel.messages') }}">
                        <span class="quick-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                            </svg>
                        </span>
                        پیام‌های من
                        <svg class="quick-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 18l-6-6 6-6"/>
                        </svg>
                    </a>
                </li>
                <li>
                    <a href="{{ route('panel.profile') }}">
                        <span class="quick-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </span>
                        ویرایش حساب
                        <svg class="quick-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 18l-6-6 6-6"/>
                        </svg>
                    </a>
                </li>
            </ul>
        </aside>
    </div>

    <div class="dashboard-note reveal">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 8h.01M11 12h1v4h1"/>
        </svg>
        <span>این داشبورد فقط ظاهر است. بعداً می‌توانید داده‌های واقعی را از کنترلر به همین بخش‌ها وصل کنید.</span>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/dashboard.js') }}" defer></script>
@endpush
