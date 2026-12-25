@extends('panel.layouts.panel')

@section('title', 'سبد خرید')
@section('page-title', 'سبد خرید')
@section('page-subtitle', 'کالاهای منتخب شما برای خرید')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/cart.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">سبد خرید</h1>
            <p class="page-subtitle">کالاها را بررسی کنید و سپس به پرداخت بروید</p>
        </div>
        <span class="badge badge-users" data-cart-count>۳ قلم کالا</span>
    </div>

    @php
        // Sample cart items for the appearance only
        $cartItems = [
            ['name' => 'هدفون بی‌سیم ضد نویز مدل Pro', 'meta' => 'مشکی · گارانتی ۱۸ ماهه', 'price' => 2450000, 'qty' => 1, 'tone' => 1],
            ['name' => 'اسپیکر بلوتوثی قابل حمل', 'meta' => 'آبی نفتی', 'price' => 740000, 'qty' => 1, 'tone' => 2],
            ['name' => 'مبدل هدفون به USB-C', 'meta' => 'مشکی', 'price' => 150000, 'qty' => 2, 'tone' => 3],
        ];
    @endphp

    <div class="cart-layout" data-cart>
        <section class="card cart-card">
            <header class="card-head">
                <h2>کالاهای سبد</h2>
                <span class="cart-hint">قیمت‌ها به تومان است</span>
            </header>

            <ul class="cart-items" data-cart-items>
                @foreach ($cartItems as $item)
                    <li class="cart-item" data-cart-item data-price="{{ $item['price'] }}" data-qty="{{ $item['qty'] }}">
                        <span class="cart-thumb tone-{{ $item['tone'] }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                                <path d="M3.3 7L12 12l8.7-5M12 22V12"/>
                            </svg>
                        </span>

                        <div class="cart-info">
                            <strong>{{ $item['name'] }}</strong>
                            <small>{{ $item['meta'] }}</small>
                            <span class="cart-unit">{{ number_format($item['price']) }} تومان</span>
                        </div>

                        <div class="qty-box" aria-label="تعداد">
                            <button type="button" data-qty-step="1" aria-label="افزایش تعداد">+</button>
                            <input type="text" value="{{ $item['qty'] }}" readonly aria-label="تعداد کالا">
                            <button type="button" data-qty-step="-1" aria-label="کاهش تعداد">−</button>
                        </div>

                        <div class="cart-line">
                            <strong data-line-total>{{ number_format($item['price'] * $item['qty']) }}</strong>
                            <small>تومان</small>
                        </div>

                        <button type="button" class="cart-remove" data-cart-remove aria-label="حذف کالا" title="حذف کالا">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/>
                                <path d="M10 11v6M14 11v6"/>
                            </svg>
                        </button>
                    </li>
                @endforeach
            </ul>

            <div class="empty-state cart-empty" data-cart-empty hidden>
                <span class="empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 4h2l2.4 11a2 2 0 0 0 2 1.6h8.2a2 2 0 0 0 2-1.5L21 8H6"/>
                        <circle cx="10" cy="20" r="1.4"/>
                        <circle cx="17" cy="20" r="1.4"/>
                    </svg>
                </span>
                <strong>سبد خرید شما خالی است</strong>
                <span>کالاهای مورد نظر خود را از فروشگاه انتخاب کنید.</span>
                <a href="{{ route('home') }}" class="btn btn-primary">رفتن به فروشگاه</a>
            </div>

            <div class="cart-coupon" data-cart-coupon>
                <div class="form-group">
                    <label class="form-label" for="cart-coupon-code">کد تخفیف</label>
                    <div class="coupon-row">
                        <input type="text" class="form-input" id="cart-coupon-code" placeholder="مثلاً WELCOME10">
                        <button type="button" class="btn btn-soft" data-toast="کد تخفیف بررسی شد (فقط ظاهر)">اعمال کد</button>
                    </div>
                </div>
            </div>
        </section>

        <aside class="card cart-summary">
            <header class="card-head">
                <h2>خلاصه سفارش</h2>
            </header>
            <div class="summary-body">
                <div class="summary-row">
                    <span>جمع کالاها</span>
                    <b data-cart-subtotal>۳٬۴۹۰٬۰۰۰ تومان</b>
                </div>
                <div class="summary-row">
                    <span>تخفیف</span>
                    <b class="is-off" data-cart-discount>−۱۵۰٬۰۰۰ تومان</b>
                </div>
                <div class="summary-row">
                    <span>هزینه ارسال</span>
                    <b>محاسبه در مرحله پرداخت</b>
                </div>
                <div class="summary-row is-total">
                    <span>مبلغ قابل پرداخت</span>
                    <b data-cart-total>۳٬۳۴۰٬۰۰۰ تومان</b>
                </div>

                <button type="button" class="btn btn-primary btn-block" data-toast="اتصال به درگاه پرداخت (فقط ظاهر)" data-checkout>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="6" width="18" height="13" rx="2"/>
                        <path d="M3 10h18"/>
                    </svg>
                    ادامه فرایند خرید
                </button>
                <a href="{{ route('home') }}" class="btn btn-outline btn-block">بازگشت به فروشگاه</a>

                <p class="summary-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3l7 3v5c0 4.5-2.8 8.2-7 10-4.2-1.8-7-5.5-7-10V6l7-3z"/>
                        <path d="M9.5 12l1.8 1.8 3.4-3.6"/>
                    </svg>
                    پرداخت امن از طریق درگاه بانکی
                </p>
            </div>
        </aside>
    </div>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/cart.js') }}" defer></script>
@endpush
