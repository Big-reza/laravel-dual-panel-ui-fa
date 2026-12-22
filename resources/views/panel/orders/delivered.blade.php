@extends('panel.layouts.panel')

@section('title', 'سفارش‌های تحویل‌شده')
@section('page-title', 'سفارش‌های من')
@section('page-subtitle', 'سفارش‌هایی که تحویل شده‌اند')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/orders.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">تحویل شده</h1>
            <p class="page-subtitle">سفارش‌هایی که تحویل شده‌اند</p>
        </div>
        <span class="badge badge-users">۳ سفارش</span>
    </div>

    <section class="card">
        <header class="card-head">
            <h2>سفارش‌های تحویل‌شده</h2>
        </header>

        <div class="toolbar orders-filters">
            <div class="filter-tabs">
                <a href="{{ route('panel.orders.index') }}" class="filter-tab">همه</a>
                <a href="{{ route('panel.orders.shipping') }}" class="filter-tab">در حال ارسال</a>
                <a href="{{ route('panel.orders.delivered') }}" class="filter-tab is-active">تحویل شده</a>
            </div>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>شماره سفارش</th>
                        <th>تاریخ تحویل</th>
                        <th>اقلام</th>
                        <th>مبلغ</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="order-code">#۱۰۲۲</span></td>
                        <td>۱۴۰۵/۰۹/۱۷</td>
                        <td>۳ قلم</td>
                        <td>۲٬۹۰۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-success">تحویل شده</span></td>
                        <td><a href="#" class="table-link" data-toast="این بخش فقط ظاهر است">خرید مجدد</a></td>
                    </tr>
                    <tr>
                        <td><span class="order-code">#۱۰۲۰</span></td>
                        <td>۱۴۰۵/۰۹/۱۲</td>
                        <td>۱ قلم</td>
                        <td>۳۲۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-success">تحویل شده</span></td>
                        <td><a href="#" class="table-link" data-toast="این بخش فقط ظاهر است">خرید مجدد</a></td>
                    </tr>
                    <tr>
                        <td><span class="order-code">#۱۰۱۸</span></td>
                        <td>۱۴۰۵/۰۹/۰۵</td>
                        <td>۲ قلم</td>
                        <td>۱٬۱۰۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-success">تحویل شده</span></td>
                        <td><a href="#" class="table-link" data-toast="این بخش فقط ظاهر است">خرید مجدد</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection
