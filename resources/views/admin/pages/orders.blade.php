@extends('admin.layouts.panel')

@section('title', 'سفارش‌ها')
@section('page-title', 'سفارش‌ها')
@section('page-subtitle', 'لیست سفارش‌های فروشگاه')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_orders.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">سفارش‌ها</h1>
            <p class="page-subtitle">همه سفارش‌های ثبت‌شده در فروشگاه</p>
        </div>
        <div class="toolbar">
            <span class="badge badge-admin">۶ سفارش</span>
            <a href="{{ route('admin.orders.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                ثبت سفارش / فاکتور
            </a>
        </div>
    </div>

    <section class="card">
        <header class="card-head">
            <h2>لیست سفارش‌ها</h2>
            <div class="toolbar">
                <input type="search" class="toolbar-search" placeholder="جستجوی شماره سفارش یا مشتری..." aria-label="جستجوی سفارش" data-table-search="orders-table">
            </div>
        </header>

        <div class="toolbar orders-filters">
            <div class="filter-tabs" data-table-tabs="orders-table">
                <button type="button" class="filter-tab is-active" data-filter="all">همه</button>
                <button type="button" class="filter-tab" data-filter="new">جدید</button>
                <button type="button" class="filter-tab" data-filter="shipping">در حال ارسال</button>
                <button type="button" class="filter-tab" data-filter="delivered">تحویل شده</button>
                <button type="button" class="filter-tab" data-filter="canceled">لغو شده</button>
            </div>
        </div>

        <div class="table-wrap">
            <table class="table" id="orders-table">
                <thead>
                    <tr>
                        <th>شماره سفارش</th>
                        <th>مشتری</th>
                        <th>تاریخ</th>
                        <th>مبلغ</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr data-status="new">
                        <td><span class="order-code">#۱۰۲۵</span></td>
                        <td>کاربر نمونه</td>
                        <td>۱۴۰۵/۰۹/۲۱</td>
                        <td>۱٬۲۵۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-admin">جدید</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.orders.show', ['id' => 1]) }}" class="table-link">مشاهده</a>
                            </div>
                        </td>
                    </tr>
                    <tr data-status="new">
                        <td><span class="order-code">#۱۰۲۴</span></td>
                        <td>سارا محمدی</td>
                        <td>۱۴۰۵/۰۹/۲۱</td>
                        <td>۸۹۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-admin">جدید</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.orders.show', ['id' => 1]) }}" class="table-link">مشاهده</a>
                            </div>
                        </td>
                    </tr>
                    <tr data-status="shipping">
                        <td><span class="order-code">#۱۰۲۳</span></td>
                        <td>علی رضایی</td>
                        <td>۱۴۰۵/۰۹/۲۰</td>
                        <td>۴۸۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-warning">در حال ارسال</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.orders.show', ['id' => 1]) }}" class="table-link">مشاهده</a>
                            </div>
                        </td>
                    </tr>
                    <tr data-status="delivered">
                        <td><span class="order-code">#۱۰۲۲</span></td>
                        <td>مریم احمدی</td>
                        <td>۱۴۰۵/۰۹/۱۹</td>
                        <td>۲٬۹۰۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-success">تحویل شده</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.orders.show', ['id' => 1]) }}" class="table-link">مشاهده</a>
                            </div>
                        </td>
                    </tr>
                    <tr data-status="canceled">
                        <td><span class="order-code">#۱۰۲۱</span></td>
                        <td>رضا کریمی</td>
                        <td>۱۴۰۵/۰۹/۱۸</td>
                        <td>۷۶۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-danger">لغو شده</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.orders.show', ['id' => 1]) }}" class="table-link">مشاهده</a>
                            </div>
                        </td>
                    </tr>
                    <tr data-status="delivered">
                        <td><span class="order-code">#۱۰۲۰</span></td>
                        <td>کاربر نمونه</td>
                        <td>۱۴۰۵/۰۹/۱۷</td>
                        <td>۳۲۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-success">تحویل شده</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.orders.show', ['id' => 1]) }}" class="table-link">مشاهده</a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="empty-state" data-table-empty="orders-table" hidden>
            <span class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="M20 20l-3.5-3.5"/>
                </svg>
            </span>
            <strong>سفارشی پیدا نشد</strong>
            <span>عبارت جستجو یا فیلتر را تغییر دهید.</span>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_orders.js') }}" defer></script>
@endpush
