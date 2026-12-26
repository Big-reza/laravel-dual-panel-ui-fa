@extends('admin.layouts.panel')

@section('title', 'لاگ‌های سیستم')
@section('page-title', 'لاگ‌های سیستم')
@section('page-subtitle', 'خطاها، دستورها و رویدادهای مهم سیستم')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_logs.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">لاگ‌های سیستم</h1>
            <p class="page-subtitle">برای بررسی، یکی از دسته‌های زیر را انتخاب کنید</p>
        </div>
        <button type="button" class="btn btn-outline" data-toast="فایل‌های لاگ پاک شد (فقط ظاهر)">پاک کردن لاگ‌ها</button>
    </div>

    <section class="card logs-card">
        <header class="card-head">
            <h2>دسته‌های لاگ</h2>
            <div class="filter-tabs" role="radiogroup" aria-label="دسته لاگ">
                <label class="filter-tab"><input type="radio" name="log_tab" value="laravel" checked>laravel.log</label>
                <label class="filter-tab"><input type="radio" name="log_tab" value="commands">اجرای دستورها</label>
                <label class="filter-tab"><input type="radio" name="log_tab" value="ip">لاگ IP</label>
                <label class="filter-tab"><input type="radio" name="log_tab" value="profit">لاگ سود</label>
            </div>
        </header>

        {{-- Laravel error log --}}
        <div class="log-panel" data-log-panel="laravel">
            <div class="log-toolbar">
                <span class="log-meta">۳ خطا · ۲ هشدار · ۱ اطلاع</span>
                <select class="form-select log-level" data-log-level aria-label="فیلتر سطح لاگ">
                    <option value="all">همه سطوح</option>
                    <option value="error">خطا</option>
                    <option value="warning">هشدار</option>
                    <option value="info">اطلاع</option>
                </select>
            </div>
            <pre class="log-viewer" dir="ltr"><span class="log-line" data-level="error">[2026-10-04 11:32:08] production.ERROR: Route [panel.profile] not defined {"exception":"RouteNotFoundException"}</span>
<span class="log-line" data-level="error">[2026-10-04 09:15:44] production.ERROR: SQLSTATE[42S22]: Column not found: 1054 Unknown column 'national_code'</span>
<span class="log-line" data-level="warning">[2026-10-03 18:04:12] production.WARNING: Slow query detected (2.4s): select * from orders</span>
<span class="log-line" data-level="info">[2026-10-03 12:20:00] production.INFO: Order 1026 created by user 12</span>
<span class="log-line" data-level="warning">[2026-10-02 20:10:31] production.WARNING: Queue job SendOrderSms delayed</span>
<span class="log-line" data-level="error">[2026-10-02 08:45:19] production.ERROR: Call to undefined function number_format_persian()</span>
<span class="log-line" data-level="info">[2026-10-01 10:00:02] production.INFO: Scheduler run completed successfully</span></pre>
        </div>

        {{-- Command log --}}
        <div class="log-panel" data-log-panel="commands">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>دستور</th>
                            <th>اجراکننده</th>
                            <th>زمان</th>
                            <th>مدت</th>
                            <th>وضعیت</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="log-command">php artisan migrate</span></td>
                            <td>مدیر سایت</td>
                            <td>۱۴۰۵/۱۰/۰۳ · ۲۳:۱۰</td>
                            <td>۱.۲ ثانیه</td>
                            <td><span class="badge badge-success">موفق</span></td>
                        </tr>
                        <tr>
                            <td><span class="log-command">php artisan cache:clear</span></td>
                            <td>مدیر سایت</td>
                            <td>۱۴۰۵/۱۰/۰۲ · ۰۹:۳۰</td>
                            <td>۰.۴ ثانیه</td>
                            <td><span class="badge badge-success">موفق</span></td>
                        </tr>
                        <tr>
                            <td><span class="log-command">php artisan queue:work</span></td>
                            <td>سیستم</td>
                            <td>۱۴۰۵/۱۰/۰۱ · ۰۲:۰۰</td>
                            <td>—</td>
                            <td><span class="badge badge-warning">در حال اجرا</span></td>
                        </tr>
                        <tr>
                            <td><span class="log-command">php artisan config:cache</span></td>
                            <td>مدیر سایت</td>
                            <td>۱۴۰۵/۰۹/۲۹ · ۱۶:۴۵</td>
                            <td>۰.۷ ثانیه</td>
                            <td><span class="badge badge-danger">ناموفق</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- IP log --}}
        <div class="log-panel" data-log-panel="ip">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>IP</th>
                            <th>کاربر</th>
                            <th>مسیر</th>
                            <th>تاریخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="log-command">192.168.1.24</span></td>
                            <td>کاربر مهمان</td>
                            <td><span class="log-command">/panel/login</span></td>
                            <td>۱۴۰۵/۱۰/۰۴ · ۱۰:۱۲</td>
                        </tr>
                        <tr>
                            <td><span class="log-command">192.168.1.24</span></td>
                            <td>کاربر مهمان</td>
                            <td><span class="log-command">/panel/login</span></td>
                            <td>۱۴۰۵/۱۰/۰۴ · ۱۰:۱۰</td>
                        </tr>
                        <tr>
                            <td><span class="log-command">10.0.0.8</span></td>
                            <td>مدیر سایت</td>
                            <td><span class="log-command">/admin</span></td>
                            <td>۱۴۰۵/۱۰/۰۳ · ۲۳:۰۵</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Profit log --}}
        <div class="log-panel" data-log-panel="profit">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>سفارش</th>
                            <th>مبلغ فروش</th>
                            <th>سود</th>
                            <th>تاریخ</th>
                            <th>وضعیت</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="order-code">#۱۰۲۶</span></td>
                            <td>۲٬۷۴۵٬۰۰۰ تومان</td>
                            <td><span class="log-profit">+۵۱۲٬۰۰۰ تومان</span></td>
                            <td>۱۴۰۵/۱۰/۰۴</td>
                            <td><span class="badge badge-warning">در انتظار پرداخت</span></td>
                        </tr>
                        <tr>
                            <td><span class="order-code">#۱۰۲۴</span></td>
                            <td>۲٬۲۵۵٬۰۰۰ تومان</td>
                            <td><span class="log-profit">+۴۱۸٬۰۰۰ تومان</span></td>
                            <td>۱۴۰۵/۱۰/۰۲</td>
                            <td><span class="badge badge-success">ثبت‌شده</span></td>
                        </tr>
                        <tr>
                            <td><span class="order-code">#۱۰۲۱</span></td>
                            <td>۳٬۲۰۰٬۰۰۰ تومان</td>
                            <td><span class="log-loss">−۳٬۲۰۰٬۰۰۰ تومان</span></td>
                            <td>۱۴۰۵/۰۹/۱۰</td>
                            <td><span class="badge badge-danger">لغو شده</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection
