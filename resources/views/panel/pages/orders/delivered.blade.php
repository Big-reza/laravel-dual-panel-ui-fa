@extends('panel.layouts.panel')

@section('title', 'سفارش‌های تحویل‌شده')
@section('page-title', 'سفارش‌های من')
@section('page-subtitle', 'سفارش‌هایی که با موفقیت تحویل شده‌اند')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_orders.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">تحویل شده</h1>
            <p class="page-subtitle">سفارش‌هایی که با موفقیت تحویل شده‌اند</p>
        </div>
        <span class="badge badge-users">۲ سفارش</span>
    </div>

    @php
        // Sample delivered orders for the appearance only
        $orders = [
            [
                'number' => '۱۰۲۲', 'date' => '۱۴۰۵/۰۹/۱۵', 'kind' => 'سفارش',
                'status' => 'delivered', 'status_label' => 'تحویل شده', 'status_class' => 'badge-success',
                'items' => [
                    ['name' => 'لامپ رومیزی مطالعه هوشمند', 'meta' => 'سفید', 'qty' => '۱', 'total' => '۴۳۰٬۰۰۰', 'tone' => 3],
                    ['name' => 'کیف چرم دست‌دوز', 'meta' => 'قهوه‌ای', 'qty' => '۱', 'total' => '۹۸۰٬۰۰۰', 'tone' => 4],
                ],
                'shipping' => null, 'discount' => null, 'total' => '۱٬۴۱۰٬۰۰۰',
            ],
            [
                'number' => '۱۰۲۰', 'date' => '۱۴۰۵/۰۹/۰۵', 'kind' => 'سفارش', 'status' => 'delivered',
                'status_label' => 'تحویل شده', 'status_class' => 'badge-success',
                'items' => [
                    ['name' => 'مبدل هدفون به USB-C', 'meta' => 'مشکی', 'qty' => '۲', 'total' => '۳۰۰٬۰۰۰', 'tone' => 2],
                ],
                'shipping' => null, 'discount' => null, 'total' => '۳۰۰٬۰۰۰',
            ],
        ];
    @endphp

    <section class="card">
        <header class="card-head">
            <h2>سفارش‌های تحویل‌شده</h2>
        </header>

        <div class="orders-toolbar">
            <div class="filter-tabs">
                <a href="{{ route('panel.orders.index') }}" class="filter-tab">همه</a>
                <a href="{{ route('panel.orders.shipping') }}" class="filter-tab">در حال ارسال</a>
                <a href="{{ route('panel.orders.delivered') }}" class="filter-tab is-active">تحویل شده</a>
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
