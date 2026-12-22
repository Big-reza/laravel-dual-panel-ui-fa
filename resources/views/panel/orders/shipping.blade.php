@extends('panel.layouts.panel')

@section('title', 'سفارش‌های در حال ارسال')
@section('page-title', 'سفارش‌های من')
@section('page-subtitle', 'سفارش‌هایی که در مسیر ارسال هستند')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/orders.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">در حال ارسال</h1>
            <p class="page-subtitle">سفارش‌هایی که در مسیر ارسال هستند</p>
        </div>
        <span class="badge badge-users">۳ سفارش</span>
    </div>

    <section class="card">
        <header class="card-head">
            <h2>سفارش‌های در حال ارسال</h2>
        </header>

        <div class="toolbar orders-filters">
            <div class="filter-tabs">
                <a href="{{ route('panel.orders.index') }}" class="filter-tab">همه</a>
                <a href="{{ route('panel.orders.shipping') }}" class="filter-tab is-active">در حال ارسال</a>
                <a href="{{ route('panel.orders.delivered') }}" class="filter-tab">تحویل شده</a>
            </div>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>شماره سفارش</th>
                        <th>تاریخ ارسال</th>
                        <th>اقلام</th>
                        <th>مبلغ</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="order-code">#۱۰۲۵</span></td>
                        <td>۱۴۰۵/۰۹/۲۱</td>
                        <td>۱ قلم</td>
                        <td>۸۹۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-warning">در حال ارسال</span></td>
                        <td><a href="#" class="table-link" data-toast="این بخش فقط ظاهر است">پیگیری مرسوله</a></td>
                    </tr>
                    <tr>
                        <td><span class="order-code">#۱۰۲۴</span></td>
                        <td>۱۴۰۵/۰۹/۲۱</td>
                        <td>۲ قلم</td>
                        <td>۱٬۲۵۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-warning">در حال ارسال</span></td>
                        <td><a href="#" class="table-link" data-toast="این بخش فقط ظاهر است">پیگیری مرسوله</a></td>
                    </tr>
                    <tr>
                        <td><span class="order-code">#۱۰۲۳</span></td>
                        <td>۱۴۰۵/۰۹/۲۰</td>
                        <td>۱ قلم</td>
                        <td>۴۸۰٬۰۰۰ تومان</td>
                        <td><span class="badge badge-warning">در حال ارسال</span></td>
                        <td><a href="#" class="table-link" data-toast="این بخش فقط ظاهر است">پیگیری مرسوله</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection
