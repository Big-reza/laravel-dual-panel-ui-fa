@extends('admin.layouts.panel')

@section('title', 'داشبورد مدیریت')
@section('page-title', 'داشبورد')
@section('page-subtitle', 'نمای کلی وضعیت فروشگاه')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/dashboard.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">داشبورد مدیریت</h1>
            <p class="page-subtitle">خلاصه‌ای از وضعیت فروشگاه در یک نگاه</p>
        </div>
        <a href="{{ route('admin.contacts') }}" class="btn btn-soft">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="4" width="20" height="16" rx="2"/>
                <path d="M22 6l-10 7L2 6"/>
            </svg>
            مشاهده پیام‌های تماس
        </a>
    </div>

    {{-- Stat cards --}}
    <div class="stats-grid">
        <div class="stat-card reveal">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>کاربران فعال</small>
                <strong>۱٬۲۴۸</strong>
                <span>+۱۲٪ نسبت به ماه قبل</span>
            </span>
        </div>

        <div class="stat-card reveal">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"/>
                    <path d="M3 6h18"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>سفارش‌های امروز</small>
                <strong>۸۶</strong>
                <span>+۸٪ نسبت به دیروز</span>
            </span>
        </div>

        <div class="stat-card reveal">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                    <path d="M22 6l-10 7L2 6"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>پیام‌های تماس</small>
                <strong>۱۲</strong>
                <span>۳ پیام جدید</span>
            </span>
        </div>

        <div class="stat-card reveal">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2v20"/>
                    <path d="M17 6.5c0-1.9-2.2-3-5-3s-5 1.1-5 3 2.2 2.7 5 3.3 5 1.4 5 3.4-2.2 3.1-5 3.1-5-1.2-5-3.1"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>فروش این ماه</small>
                <strong>۸۴٬۵۰۰٬۰۰۰</strong>
                <span>تومان</span>
            </span>
        </div>
    </div>

    {{-- Tables + status --}}
    <div class="dashboard-grid">
        <section class="card dashboard-card reveal">
            <header class="card-head">
                <h2>آخرین سفارش‌ها</h2>
                <span class="badge badge-admin">آماده اتصال به دیتا</span>
            </header>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>شماره سفارش</th>
                            <th>مشتری</th>
                            <th>وضعیت</th>
                            <th>مبلغ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#۱۰۲۴</td>
                            <td>کاربر نمونه</td>
                            <td><span class="badge badge-success">تکمیل شده</span></td>
                            <td>۱٬۲۵۰٬۰۰۰ تومان</td>
                        </tr>
                        <tr>
                            <td>#۱۰۲۳</td>
                            <td>کاربر نمونه</td>
                            <td><span class="badge badge-warning">در حال ارسال</span></td>
                            <td>۴۸۰٬۰۰۰ تومان</td>
                        </tr>
                        <tr>
                            <td>#۱۰۲۲</td>
                            <td>کاربر نمونه</td>
                            <td><span class="badge badge-admin">در انتظار پرداخت</span></td>
                            <td>۲٬۹۰۰٬۰۰۰ تومان</td>
                        </tr>
                        <tr>
                            <td>#۱۰۲۱</td>
                            <td>کاربر نمونه</td>
                            <td><span class="badge badge-danger">لغو شده</span></td>
                            <td>۷۶۰٬۰۰۰ تومان</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="card dashboard-card reveal">
            <header class="card-head">
                <h2>وضعیت سیستم</h2>
                <span class="badge badge-success">آنلاین</span>
            </header>
            <ul class="status-list">
                <li class="status-item">
                    <div class="status-head">
                        <span>هدف فروش ماه</span>
                        <strong>۷۲٪</strong>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" data-value="72" style="width: 72%"></div>
                    </div>
                    <span class="status-value">۷۲٪ از هدف ماهانه محقق شده است</span>
                </li>
                <li class="status-item">
                    <div class="status-head">
                        <span>ظرفیت انبار</span>
                        <strong>۴۵٪</strong>
                    </div>
                    <div class="progress">
                        <div class="progress-bar is-alt" data-value="45" style="width: 45%"></div>
                    </div>
                    <span class="status-value">۴۵٪ از فضای انبار پر شده است</span>
                </li>
                <li class="status-item">
                    <div class="status-head">
                        <span>رضایت مشتریان</span>
                        <strong>۹۰٪</strong>
                    </div>
                    <div class="progress">
                        <div class="progress-bar is-green" data-value="90" style="width: 90%"></div>
                    </div>
                    <span class="status-value">۹۰٪ از نظرسنجی‌ها مثبت بوده است</span>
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
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/dashboard.js') }}" defer></script>
@endpush
