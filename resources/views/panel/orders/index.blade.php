@extends('panel.layouts.panel')

@section('title', 'سفارش‌های من')
@section('page-title', 'سفارش‌های من')
@section('page-subtitle', 'همه سفارش‌های ثبت‌شده شما')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/orders.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">سفارش‌های من</h1>
            <p class="page-subtitle">لیست همه سفارش‌ها و وضعیت آن‌ها</p>
        </div>
        <span class="badge badge-users">۴ سفارش</span>
    </div>

    <section class="card">
        <header class="card-head">
            <h2>همه سفارش‌ها</h2>
            <div class="toolbar">
                <input type="search" class="toolbar-search" placeholder="جستجوی شماره سفارش..." aria-label="جستجوی سفارش" data-table-search="panel-orders-table">
            </div>
        </header>

        <div class="toolbar orders-filters">
            <div class="filter-tabs">
                <a href="{{ route('panel.orders.index') }}" class="filter-tab is-active">همه</a>
                <a href="{{ route('panel.orders.shipping') }}" class="filter-tab">در حال ارسال</a>
                <a href="{{ route('panel.orders.delivered') }}" class="filter-tab">تحویل شده</a>
            </div>
        </div>

        <div class="table-wrap">
            <table class="table" id="panel-orders-table">
                <thead>
                    <tr>
                        <th>شماره سفارش</th>
                        <th>تاریخ ثبت</th>
                        <th>اقلام</th>
                        <th>مبلغ</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="order-code">#۱۰۲۴</span></td>
                        <td>۱۴۰۵/۰۹/۲۱</td>
                        <td>۲ قلم</td>
                        <td>۱٬۲۵۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-warning">در حال ارسال</span></td>
                        <td><a href="#" class="table-link" data-toast="این بخش فقط ظاهر است">جزئیات</a></td>
                    </tr>
                    <tr>
                        <td><span class="order-code">#۱۰۲۳</span></td>
                        <td>۱۴۰۵/۰۹/۲۰</td>
                        <td>۱ قلم</td>
                        <td>۴۸۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-warning">در حال ارسال</span></td>
                        <td><a href="#" class="table-link" data-toast="این بخش فقط ظاهر است">جزئیات</a></td>
                    </tr>
                    <tr>
                        <td><span class="order-code">#۱۰۲۲</span></td>
                        <td>۱۴۰۵/۰۹/۱۵</td>
                        <td>۳ قلم</td>
                        <td>۲٬۹۰۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-success">تحویل شده</span></td>
                        <td><a href="#" class="table-link" data-toast="این بخش فقط ظاهر است">جزئیات</a></td>
                    </tr>
                    <tr>
                        <td><span class="order-code">#۱۰۲۰</span></td>
                        <td>۱۴۰۵/۰۹/۱۰</td>
                        <td>۱ قلم</td>
                        <td>۳۲۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-success">تحویل شده</span></td>
                        <td><a href="#" class="table-link" data-toast="این بخش فقط ظاهر است">جزئیات</a></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="empty-state" data-table-empty="panel-orders-table" hidden>
            <span class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="M20 20l-3.5-3.5"/>
                </svg>
            </span>
            <strong>سفارشی پیدا نشد</strong>
            <span>عبارت جستجو را تغییر دهید.</span>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/orders.js') }}" defer></script>
@endpush
