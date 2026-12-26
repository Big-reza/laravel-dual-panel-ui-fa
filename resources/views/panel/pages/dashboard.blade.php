@extends('panel.layouts.panel')

@section('title', 'داشبورد کاربری')
@section('page-title', 'داشبورد')
@section('page-subtitle', 'خلاصه‌ای از فعالیت حساب شما')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_dashboard.css') }}">
@endpush

@section('content')
    @php
        // Shows the signed-in user name when available, with a safe fallback
        $panelUser = auth()->user();
        $panelName = data_get($panelUser, 'name') ?: 'کاربر مهمان';
    @endphp

    {{-- Welcome banner --}}
    <section class="welcome-card reveal">
        <div class="welcome-text">
            <h2>{{ $panelName }} عزیز، خوش آمدید</h2>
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

    {{-- Pending invoice notice --}}
    <section class="dash-banner reveal">
        <span class="dash-banner-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 9v4M12 17h.01"/>
                <path d="M10.3 3.9L2.4 18a2 2 0 0 0 1.7 3h15.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/>
            </svg>
        </span>
        <div class="dash-banner-text">
            <strong>۱ فاکتور در انتظار پرداخت دارید</strong>
            <span>فاکتور شماره ۱۰۲۶ با مبلغ ۲٬۷۴۵٬۰۰۰ تومان تا پایان مهلت اعلام‌شده قابل پرداخت است.</span>
        </div>
        <a href="{{ route('panel.orders.index') }}" class="btn btn-primary">مشاهده و پرداخت</a>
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
                <small>سفارش‌های من</small>
                <strong>۷</strong>
                <span>۲ سفارش در انتظار پرداخت</span>
            </span>
        </div>

        <div class="stat-card reveal">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 4h2l2.4 11a2 2 0 0 0 2 1.6h8.2a2 2 0 0 0 2-1.5L21 8H6"/>
                    <circle cx="10" cy="20" r="1.4"/>
                    <circle cx="17" cy="20" r="1.4"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>کالا در سبد خرید</small>
                <strong>۳</strong>
                <span>آماده بررسی و پرداخت</span>
            </span>
        </div>

        <div class="stat-card reveal">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>تیکت‌های باز</small>
                <strong>۱</strong>
                <span>در انتظار پاسخ پشتیبانی</span>
            </span>
        </div>

        <div class="stat-card reveal">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 7h18v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/>
                    <path d="M3 7l3-4h12l3 4"/>
                    <circle cx="12" cy="13" r="2.5"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>موجودی کیف پول</small>
                <strong>۴۵۰٬۰۰۰</strong>
                <span>تومان قابل استفاده</span>
            </span>
        </div>
    </div>

    {{-- Recent orders + quick links --}}
    <div class="dashboard-grid">
        <section class="card dashboard-card reveal">
            <header class="card-head">
                <h2>سفارش‌های اخیر</h2>
                <a href="{{ route('panel.orders.index') }}" class="table-link">مشاهده همه</a>
            </header>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>شماره</th>
                            <th>تاریخ</th>
                            <th>مبلغ</th>
                            <th>وضعیت</th>
                            <th>جزئیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="order-code">#۱۰۲۶</span></td>
                            <td>۱۴۰۵/۱۰/۰۴</td>
                            <td>۲٬۷۴۵٬۰۰۰ تومان</td>
                            <td><span class="badge badge-warning">در انتظار پرداخت</span></td>
                            <td><a href="{{ route('panel.orders.index') }}" class="table-link">مشاهده</a></td>
                        </tr>
                        <tr>
                            <td><span class="order-code">#۱۰۲۴</span></td>
                            <td>۱۴۰۵/۱۰/۰۲</td>
                            <td>۲٬۲۵۵٬۰۰۰ تومان</td>
                            <td><span class="badge badge-users">در حال پردازش</span></td>
                            <td><a href="{{ route('panel.orders.index') }}" class="table-link">مشاهده</a></td>
                        </tr>
                        <tr>
                            <td><span class="order-code">#۱۰۲۳</span></td>
                            <td>۱۴۰۵/۰۹/۲۱</td>
                            <td>۷۹۰٬۰۰۰ تومان</td>
                            <td><span class="badge badge-warning">ارسال شده</span></td>
                            <td><a href="{{ route('panel.orders.shipping') }}" class="table-link">مشاهده</a></td>
                        </tr>
                        <tr>
                            <td><span class="order-code">#۱۰۲۲</span></td>
                            <td>۱۴۰۵/۰۹/۱۵</td>
                            <td>۱٬۴۱۰٬۰۰۰ تومان</td>
                            <td><span class="badge badge-success">تحویل شده</span></td>
                            <td><a href="{{ route('panel.orders.delivered') }}" class="table-link">مشاهده</a></td>
                        </tr>
                    </tbody>
                </table>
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
                    <a href="{{ route('panel.cart') }}">
                        <span class="quick-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 4h2l2.4 11a2 2 0 0 0 2 1.6h8.2a2 2 0 0 0 2-1.5L21 8H6"/>
                                <circle cx="10" cy="20" r="1.4"/>
                                <circle cx="17" cy="20" r="1.4"/>
                            </svg>
                        </span>
                        سبد خرید
                        <svg class="quick-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 18l-6-6 6-6"/>
                        </svg>
                    </a>
                </li>
                <li>
                    <a href="{{ route('panel.tickets.index') }}">
                        <span class="quick-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                            </svg>
                        </span>
                        تیکت‌های پشتیبانی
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
