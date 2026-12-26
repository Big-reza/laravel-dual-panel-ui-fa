@extends('panel.layouts.panel')

@section('title', 'سفارش‌های در حال ارسال')
@section('page-title', 'سفارش‌های من')
@section('page-subtitle', 'سفارش‌هایی که در مسیر ارسال هستند')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_orders.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">در حال ارسال</h1>
            <p class="page-subtitle">سفارش‌هایی که در مسیر ارسال هستند</p>
        </div>
        <span class="badge badge-users">۲ سفارش</span>
    </div>

    @php
        // Sample shipped orders for the appearance only
        $orders = [
            [
                'number' => '۱۰۲۳', 'date' => '۱۴۰۵/۰۹/۲۱', 'kind' => 'سفارش',
                'status' => 'shipped', 'status_label' => 'ارسال شده', 'status_class' => 'badge-warning',
                'items' => [
                    ['name' => 'اسپیکر بلوتوثی قابل حمل', 'meta' => 'آبی نفتی', 'qty' => '۱', 'total' => '۷۴۰٬۰۰۰', 'tone' => 1],
                ],
                'shipping' => '۵۰٬۰۰۰', 'discount' => null, 'total' => '۷۹۰٬۰۰۰', 'tracking' => 'IR-9876543210',
            ],
            [
                'number' => '۱۰۲۴', 'date' => '۱۴۰۵/۰۹/۲۰', 'kind' => 'سفارش', 'status' => 'shipped',
                'status_label' => 'ارسال شده', 'status_class' => 'badge-warning',
                'items' => [
                    ['name' => 'هدفون بی‌سیم ضد نویز مدل Pro', 'meta' => 'سفید · گارانتی ۱۸ ماهه', 'qty' => '۱', 'total' => '۲٬۴۵۰٬۰۰۰', 'tone' => 2],
                    ['name' => 'پایه نگهدارنده هدفون', 'meta' => 'مشکی', 'qty' => '۱', 'total' => '۳۴۰٬۰۰۰', 'tone' => 3],
                ],
                'shipping' => null, 'discount' => '۲۰۰٬۰۰۰', 'total' => '۲٬۵۹۰٬۰۰۰', 'tracking' => 'IR-1234567890',
            ],
        ];
    @endphp

    <section class="card">
        <header class="card-head">
            <h2>سفارش‌های در حال ارسال</h2>
        </header>

        <div class="orders-toolbar">
            <div class="filter-tabs">
                <a href="{{ route('panel.orders.index') }}" class="filter-tab">همه</a>
                <a href="{{ route('panel.orders.shipping') }}" class="filter-tab is-active">در حال ارسال</a>
                <a href="{{ route('panel.orders.delivered') }}" class="filter-tab">تحویل شده</a>
            </div>
        </div>

        <div class="order-list">
            @foreach ($orders as $order)
                @include('panel.pages.orders.partials.order-card', ['order' => $order])
            @endforeach
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/user_orders.js') }}" defer></script>
@endpush
