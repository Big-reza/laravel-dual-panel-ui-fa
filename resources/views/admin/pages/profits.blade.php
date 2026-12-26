@extends('admin.layouts.panel')

@section('title', 'گزارش سود')
@section('page-title', 'گزارش سود')
@section('page-subtitle', 'سود فروش و پرفروش‌ترین‌ها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_profits.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">گزارش سود فروشگاه</h1>
            <p class="page-subtitle">خلاصه سود، نمودار ماهانه و پرفروش‌ترین محصولات</p>
        </div>
        <div class="profit-periods" role="radiogroup" aria-label="بازه زمانی گزارش">
            <label><input type="radio" name="period" value="today"><span>امروز</span></label>
            <label><input type="radio" name="period" value="week"><span>این هفته</span></label>
            <label><input type="radio" name="period" value="month" checked><span>این ماه</span></label>
            <label><input type="radio" name="period" value="year"><span>امسال</span></label>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="stats-grid">
        <div class="stat-card profit">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>سود خالص این ماه</small>
                <strong>۴۸٬۲۰۰٬۰۰۰</strong>
                <span>+۱۲٪ نسبت به ماه قبل</span>
            </span>
        </div>

        <div class="stat-card sky">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"/>
                    <path d="M3 6h18"/>
                    <path d="M16 10a4 4 0 0 1-8 8"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>فروش کل</small>
                <strong>۱۹۴٬۵۰۰٬۰۰۰</strong>
                <span>۱۲۰ سفارش موفق</span>
            </span>
        </div>

        <div class="stat-card amber">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 18L18 6"/>
                    <circle cx="7" cy="7" r="2"/>
                    <circle cx="17" cy="17" r="2"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>تخفیف داده‌شده</small>
                <strong>۹٬۸۰۰٬۰۰۰</strong>
                <span>۳۴ کد تخفیف فعال</span>
            </span>
        </div>

        <div class="stat-card">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v5l3 2"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>میانگین سود هر سفارش</small>
                <strong>۴۰۱٬۰۰۰</strong>
                <span>تومان</span>
            </span>
        </div>
    </div>

    <div class="profit-grid">
        {{-- Chart --}}
        <section class="card">
            <header class="card-head">
                <h2>نمودار سود ماهانه</h2>
                <span class="badge badge-admin">۶ ماه اخیر</span>
            </header>

            <div class="profit-chart" role="img" aria-label="نمودار سود شش ماه اخیر">
                <div class="chart-col">
                    <span class="chart-bar h-45"></span>
                    <span class="chart-label">مرداد</span>
                </div>
                <div class="chart-col">
                    <span class="chart-bar h-52"></span>
                    <span class="chart-label">شهریور</span>
                </div>
                <div class="chart-col">
                    <span class="chart-bar h-38"></span>
                    <span class="chart-label">مهر</span>
                </div>
                <div class="chart-col">
                    <span class="chart-bar h-64"></span>
                    <span class="chart-label">آبان</span>
                </div>
                <div class="chart-col">
                    <span class="chart-bar h-76"></span>
                    <span class="chart-label">آذر</span>
                </div>
                <div class="chart-col is-highlight">
                    <span class="chart-bar h-94"></span>
                    <span class="chart-label">دی</span>
                </div>
            </div>

            <div class="chart-foot">
                <div class="chart-legend">
                    <span><i></i> سود ماهانه</span>
                    <span><i class="sky"></i> بهترین ماه</span>
                </div>
                <span>واحد: میلیون تومان</span>
            </div>
        </section>

        {{-- Top products --}}
        <section class="card">
            <header class="card-head">
                <h2>پرفروش‌ترین محصولات</h2>
                <span class="badge badge-admin">بر اساس سود</span>
            </header>

            <div class="rank-list">
                <div class="rank-item">
                    <div class="rank-head">
                        <span><em class="rank-num">۱</em> هدفون بی‌سیم ضد نویز</span>
                        <strong>۱۲٬۴۰۰٬۰۰۰</strong>
                    </div>
                    <div class="rank-track"><span class="rank-fill w-90"></span></div>
                </div>
                <div class="rank-item">
                    <div class="rank-head">
                        <span><em class="rank-num">۲</em> ساعت هوشمند ورزشی</span>
                        <strong>۹٬۸۰۰٬۰۰۰</strong>
                    </div>
                    <div class="rank-track"><span class="rank-fill sky w-76"></span></div>
                </div>
                <div class="rank-item">
                    <div class="rank-head">
                        <span><em class="rank-num">۳</em> کیبورد مکانیکال گیمینگ</span>
                        <strong>۷٬۲۰۰٬۰۰۰</strong>
                    </div>
                    <div class="rank-track"><span class="rank-fill w-64"></span></div>
                </div>
                <div class="rank-item">
                    <div class="rank-head">
                        <span><em class="rank-num">۴</em> پاوربانک ۲۰٬۰۰۰</span>
                        <strong>۵٬۱۰۰٬۰۰۰</strong>
                    </div>
                    <div class="rank-track"><span class="rank-fill sky w-52"></span></div>
                </div>
                <div class="rank-item">
                    <div class="rank-head">
                        <span><em class="rank-num">۵</em> اسپیکر بلوتوثی قابل حمل</span>
                        <strong>۳٬۹۰۰٬۰۰۰</strong>
                    </div>
                    <div class="rank-track"><span class="rank-fill w-40"></span></div>
                </div>
            </div>
        </section>
    </div>

    {{-- Profit by category --}}
    <section class="card">
        <header class="card-head">
            <h2>سود بر اساس دسته‌بندی</h2>
            <span class="badge badge-admin">این ماه</span>
        </header>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>دسته‌بندی</th>
                        <th>تعداد فروش</th>
                        <th>فروش کل</th>
                        <th>سود</th>
                        <th>سهم از سود</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>صوتی و تصویری</td>
                        <td>۳۸</td>
                        <td>۶۲٬۴۰۰٬۰۰۰ تومان</td>
                        <td>۱۵٬۸۰۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-success">۳۳٪</span></td>
                    </tr>
                    <tr>
                        <td>لوازم جانبی موبایل</td>
                        <td>۳۱</td>
                        <td>۴۱٬۲۰۰٬۰۰۰ تومان</td>
                        <td>۱۱٬۴۰۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-admin">۲۴٪</span></td>
                    </tr>
                    <tr>
                        <td>گجت‌های پوشیدنی</td>
                        <td>۲۲</td>
                        <td>۳۸٬۹۰۰٬۰۰۰ تومان</td>
                        <td>۹٬۶۰۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-admin">۲۰٪</span></td>
                    </tr>
                    <tr>
                        <td>لوازم جانبی کامپیوتر</td>
                        <td>۱۸</td>
                        <td>۲۹٬۵۰۰٬۰۰۰ تومان</td>
                        <td>۷٬۲۰۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-admin">۱۵٪</span></td>
                    </tr>
                    <tr>
                        <td>خانه و آشپزخانه</td>
                        <td>۱۱</td>
                        <td>۱۱٬۸۰۰٬۰۰۰ تومان</td>
                        <td>۴٬۲۰۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-warning">۸٪</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <div class="profit-note" style="margin-top: 16px;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 8h.01M11 12h1v4h1"/>
        </svg>
        <span>این گزارش فقط ظاهر است؛ اعداد نمونه هستند و پس از اتصال به دیتابیس می‌توانید داده‌های واقعی را از کنترلر به همین جدول‌ها و نمودار وصل کنید.</span>
    </div>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection
