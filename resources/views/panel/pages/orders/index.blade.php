@extends('panel.layouts.panel')

@section('title', 'سفارش‌های من')
@section('page-title', 'سفارش‌های من')
@section('page-subtitle', 'همه سفارش‌ها و فاکتورهای شما')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_orders.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">سفارش‌های من</h1>
            <p class="page-subtitle">برای دیدن جزئیات کالاها، روی هر سفارش بزنید</p>
        </div>
        <span class="badge badge-users">۷ سفارش</span>
    </div>

    @php
        // Sample orders for the appearance only
        $orders = [
            [
                'number' => '۱۰۲۶', 'date' => '۱۴۰۵/۱۰/۰۴', 'kind' => 'فاکتور',
                'status' => 'pending', 'status_label' => 'در انتظار پرداخت', 'status_class' => 'badge-warning',
                'items' => [
                    ['name' => 'هدفون بی‌سیم ضد نویز مدل Pro', 'meta' => 'مشکی · گارانتی ۱۸ ماهه', 'qty' => '۱', 'total' => '۲٬۴۵۰٬۰۰۰', 'tone' => 1],
                    ['name' => 'کیف حمل هدفون', 'meta' => 'مشکی', 'qty' => '۱', 'total' => '۲۱۰٬۰۰۰', 'tone' => 2],
                ],
                'shipping' => '۸۵٬۰۰۰', 'discount' => null, 'total' => '۲٬۷۴۵٬۰۰۰',
                'invoice_note' => 'لطفاً تا پایان مهلت اعلام‌شده پرداخت شود.', 'deadline' => 90000,
            ],
            [
                'number' => '۱۰۲۵', 'date' => '۱۴۰۵/۱۰/۰۳', 'kind' => 'سفارش',
                'status' => 'pending', 'status_label' => 'در انتظار پرداخت', 'status_class' => 'badge-warning',
                'items' => [
                    ['name' => 'ساعت هوشمند ورزشی', 'meta' => 'مشکی · بند سیلیکونی', 'qty' => '۱', 'total' => '۱٬۸۹۰٬۰۰۰', 'tone' => 2],
                ],
                'shipping' => null, 'discount' => '۱۰۰٬۰۰۰', 'total' => '۱٬۷۹۰٬۰۰۰', 'expired' => true,
            ],
            [
                'number' => '۱۰۲۴', 'date' => '۱۴۰۵/۱۰/۰۲', 'kind' => 'سفارش',
                'status' => 'processing', 'status_label' => 'در حال پردازش', 'status_class' => 'badge-users',
                'items' => [
                    ['name' => 'کیبورد مکانیکال گیمینگ', 'meta' => 'سوییچ آبی · RGB', 'qty' => '۱', 'total' => '۱٬۶۵۰٬۰۰۰', 'tone' => 4],
                    ['name' => 'پاوربانک ۲۰٬۰۰۰ میلی‌آمپر', 'meta' => 'سفید', 'qty' => '۱', 'total' => '۵۲۰٬۰۰۰', 'tone' => 3],
                ],
                'shipping' => '۸۵٬۰۰۰', 'discount' => null, 'total' => '۲٬۲۵۵٬۰۰۰',
                'note' => 'اگر امکان دارد قبل از ارسال تماس بگیرید.',
            ],
            [
                'number' => '۱۰۲۳', 'date' => '۱۴۰۵/۰۹/۲۱', 'kind' => 'سفارش',
                'status' => 'shipped', 'status_label' => 'ارسال شده', 'status_class' => 'badge-warning',
                'items' => [
                    ['name' => 'اسپیکر بلوتوثی قابل حمل', 'meta' => 'آبی نفتی', 'qty' => '۱', 'total' => '۷۴۰٬۰۰۰', 'tone' => 1],
                ],
                'shipping' => '۵۰٬۰۰۰', 'discount' => null, 'total' => '۷۹۰٬۰۰۰', 'tracking' => 'IR-9876543210',
            ],
            [
                'number' => '۱۰۲۲', 'date' => '۱۴۰۵/۰۹/۱۵', 'kind' => 'سفارش',
                'status' => 'delivered', 'status_label' => 'تحویل شده', 'status_class' => 'badge-success',
                'items' => [
                    ['name' => 'لامپ رومیزی مطالعه هوشمند', 'meta' => 'سفید', 'qty' => '۱', 'total' => '۴۳۰٬۰۰۰', 'tone' => 3],
                    ['name' => 'کیف چرم دست‌دوز', 'meta' => 'قهوه‌ای', 'qty' => '۱', 'total' => '۹۸۰٬۰۰۰', 'tone' => 4],
                ],
                'shipping' => null, 'discount' => '۰', 'total' => '۱٬۴۱۰٬۰۰۰',
            ],
            [
                'number' => '۱۰۲۱', 'date' => '۱۴۰۵/۰۹/۱۰', 'kind' => 'سفارش',
                'status' => 'canceled', 'status_label' => 'لغو شده', 'status_class' => 'badge-danger',
                'items' => [
                    ['name' => 'دوربین ورزشی ضدآب', 'meta' => 'مشکی', 'qty' => '۱', 'total' => '۳٬۲۰۰٬۰۰۰', 'tone' => 1],
                ],
                'shipping' => null, 'discount' => null, 'total' => '۳٬۲۰۰٬۰۰۰',
            ],
            [
                'number' => '۱۰۲۰', 'date' => '۱۴۰۵/۰۹/۰۵', 'kind' => 'سفارش',
                'status' => 'delivered', 'status_label' => 'تحویل شده', 'status_class' => 'badge-success',
                'items' => [
                    ['name' => 'مبدل هدفون به USB-C', 'meta' => 'مشکی', 'qty' => '۲', 'total' => '۳۰۰٬۰۰۰', 'tone' => 2],
                ],
                'shipping' => null, 'discount' => null, 'total' => '۳۰۰٬۰۰۰',
            ],
        ];
    @endphp

    <section class="card">
        <header class="card-head">
            <h2>همه سفارش‌ها</h2>
            <div class="toolbar">
                <input type="search" class="toolbar-search" placeholder="جستجوی شماره سفارش یا کالا..." aria-label="جستجوی سفارش" data-orders-search>
            </div>
        </header>

        <div class="orders-toolbar">
            <div class="filter-tabs" data-orders-tabs>
                <button type="button" class="filter-tab is-active" data-filter="all">همه</button>
                <button type="button" class="filter-tab" data-filter="pending">در انتظار پرداخت</button>
                <button type="button" class="filter-tab" data-filter="processing">در حال پردازش</button>
                <button type="button" class="filter-tab" data-filter="shipped">ارسال شده</button>
                <button type="button" class="filter-tab" data-filter="delivered">تحویل شده</button>
                <button type="button" class="filter-tab" data-filter="canceled">لغو و ناموفق</button>
            </div>
        </div>

        <div class="order-list" data-orders-list>
            @foreach ($orders as $order)
                @include('panel.pages.orders.partials.order-card', ['order' => $order])
            @endforeach
        </div>

        <div class="empty-state" data-orders-empty hidden>
            <span class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="M20 20l-3.5-3.5"/>
                </svg>
            </span>
            <strong>سفارشی پیدا نشد</strong>
            <span>عبارت جستجو یا فیلتر را تغییر دهید.</span>
        </div>

        <nav class="order-pagination" aria-label="صفحه‌بندی سفارش‌ها">
            <a href="#" class="is-disabled">قبلی</a>
            <a href="#" class="is-active">۱</a>
            <a href="#">۲</a>
            <a href="#">بعدی</a>
        </nav>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/user_orders.js') }}" defer></script>
@endpush
