@extends('panel.layouts.panel')

@section('title', 'جزئیات سفارش #۱۰۲۳')
@section('page-title', 'جزئیات سفارش')
@section('page-subtitle', 'وضعیت ارسال، کالاها و فاکتور سفارش')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_orders.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_order-show.css') }}">
@endpush

@section('content')
    @php
        // Sample order data for the appearance only
        $order = [
            'number' => '۱۰۲۳',
            'date' => '۱۴۰۵/۰۹/۲۱',
            'status_label' => 'ارسال شده',
            'status_class' => 'badge-warning',
            'items' => [
                ['name' => 'اسپیکر بلوتوثی قابل حمل', 'meta' => 'آبی نفتی · ضدآب', 'qty' => '۱', 'total' => '۷۴۰٬۰۰۰', 'tone' => 1],
            ],
            'shipping' => '۵۰٬۰۰۰',
            'discount' => null,
            'total' => '۷۹۰٬۰۰۰',
            'tracking' => 'IR-9876543210',
            'shipping_method' => 'پست پیشتاز',
            'address' => ['receiver' => 'کاربر نمونه', 'phone' => '۰۹۱۲۳۴۵۶۷۸۹', 'text' => 'تهران، خیابان نمونه، پلاک ۱۲، واحد ۴', 'postal' => '۱۹۸۷۶۵۴۳۲۱'],
            'payment' => 'پرداخت آنلاین · کارت بانکی',
            'paid_at' => '۱۴۰۵/۰۹/۲۱ · ۱۶:۴۰',
        ];
    @endphp

    <div class="page-head">
        <div>
            <h1 class="page-title">سفارش #{{ $order['number'] }}</h1>
            <p class="page-subtitle">ثبت‌شده در {{ $order['date'] }} · {{ count($order['items']) }} قلم کالا</p>
        </div>
        <div class="toolbar">
            <a href="{{ route('panel.orders.index') }}" class="btn btn-outline">بازگشت به سفارش‌ها</a>
            <button type="button" class="btn btn-soft" data-toast="چاپ فاکتور (فقط ظاهر)">چاپ فاکتور</button>
        </div>
    </div>

    <div class="order-detail-grid">
        <div class="order-detail-main">
            {{-- Status and steps --}}
            <section class="card">
                <div class="order-detail-head">
                    <span class="badge {{ $order['status_class'] }}">{{ $order['status_label'] }}</span>
                    <span class="order-total-big">{{ $order['total'] }} تومان</span>
                </div>
                <ol class="order-steps">
                    <li class="is-done">ثبت سفارش<small>۱۴۰۵/۰۹/۲۱</small></li>
                    <li class="is-done">پرداخت<small>۱۴۰۵/۰۹/۲۱</small></li>
                    <li class="is-done">ارسال<small>۱۴۰۵/۰۹/۲۲</small></li>
                    <li class="is-current">تحویل<small>در مسیر</small></li>
                </ol>
            </section>

            {{-- Items --}}
            <section class="card">
                <header class="card-head">
                    <h2>کالاهای سفارش</h2>
                    <span class="badge badge-users">{{ count($order['items']) }} قلم</span>
                </header>
                <ul class="order-items order-detail-items">
                    @foreach ($order['items'] as $item)
                        <li>
                            <span class="order-thumb tone-{{ $item['tone'] }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                                    <path d="M3.3 7L12 12l8.7-5M12 22V12"/>
                                </svg>
                            </span>
                            <span class="order-item-info">
                                <strong>{{ $item['name'] }}</strong>
                                <small>{{ $item['meta'] }} × {{ $item['qty'] }}</small>
                            </span>
                            <b>{{ $item['total'] }} تومان</b>
                        </li>
                    @endforeach
                </ul>
                <ul class="order-detail-totals">
                    <li><span>هزینه ارسال</span><b>{{ $order['shipping'] }} تومان</b></li>
                    @if ($order['discount'])
                        <li><span>تخفیف</span><b class="is-off">−{{ $order['discount'] }} تومان</b></li>
                    @endif
                    <li class="is-total"><span>مبلغ پرداخت‌شده</span><b>{{ $order['total'] }} تومان</b></li>
                </ul>
            </section>

            {{-- Tracking --}}
            <section class="card">
                <header class="card-head">
                    <h2>کد رهگیری مرسوله</h2>
                    <span class="badge badge-users">{{ $order['shipping_method'] }}</span>
                </header>
                <div class="tracking-box">
                    <b class="order-tracking" data-tracking-code>{{ $order['tracking'] }}</b>
                    <button type="button" class="btn btn-soft btn-sm" data-copy-tracking>کپی کد</button>
                    <span class="tracking-hint">برای پیگیری مرسوله، کد بالا را در سامانه پست وارد کنید.</span>
                </div>
            </section>
        </div>

        <aside class="order-detail-side">
            <section class="card">
                <div class="detail-block">
                    <h3>اطلاعات ارسال</h3>
                    <div class="kv">
                        <div class="kv-row"><span>گیرنده</span><b>{{ $order['address']['receiver'] }}</b></div>
                        <div class="kv-row"><span>موبایل</span><b dir="ltr">{{ $order['address']['phone'] }}</b></div>
                    </div>
                    <p class="detail-text">{{ $order['address']['text'] }}</p>
                    <div class="kv">
                        <div class="kv-row"><span>کد پستی</span><b dir="ltr">{{ $order['address']['postal'] }}</b></div>
                        <div class="kv-row"><span>روش ارسال</span><b>{{ $order['shipping_method'] }}</b></div>
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="detail-block">
                    <h3>پرداخت</h3>
                    <div class="kv">
                        <div class="kv-row"><span>روش پرداخت</span><b>{{ $order['payment'] }}</b></div>
                        <div class="kv-row"><span>زمان پرداخت</span><b>{{ $order['paid_at'] }}</b></div>
                        <div class="kv-row"><span>وضعیت</span><b><span class="badge badge-success">پرداخت شده</span></b></div>
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="detail-block">
                    <h3>پشتیبانی</h3>
                    <p class="detail-text">درباره این سفارش سوالی دارید؟ با پشتیبانی در تماس باشید.</p>
                    <div class="detail-actions">
                        <a href="{{ route('panel.tickets.create') }}" class="btn btn-outline btn-sm">ثبت تیکت</a>
                        <a href="{{ route('panel.tickets.show', ['id' => 1]) }}" class="btn btn-outline btn-sm">پیگیری درخواست</a>
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="detail-block">
                    <h3>اقدامات سفارش</h3>
                    <div class="detail-actions">
                        <button type="button" class="btn btn-primary btn-sm" data-toast="تحویل سفارش ثبت شد (فقط ظاهر)">تحویل گرفتم</button>
                        <button type="button" class="btn btn-outline btn-sm" data-toast="پیگیری مرسوله (فقط ظاهر)">پیگیری مرسوله</button>
                    </div>
                </div>
            </section>
        </aside>
    </div>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/user_order-show.js') }}" defer></script>
@endpush
