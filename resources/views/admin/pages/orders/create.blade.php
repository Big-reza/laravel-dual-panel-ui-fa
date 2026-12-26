@extends('admin.layouts.panel')

@section('title', 'ثبت سفارش جدید')
@section('page-title', 'ثبت سفارش جدید')
@section('page-subtitle', 'ساخت سفارش یا فاکتور برای مشتری')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_orders.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_order-create.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">ثبت سفارش / فاکتور</h1>
            <p class="page-subtitle">سفارش تازه بسازید یا فاکتور قابل پرداخت برای مشتری صادر کنید</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline">بازگشت به لیست</a>
    </div>

    {{-- Customer and order info --}}
    <section class="card form-card">
        <header class="card-head">
            <h2>اطلاعات مشتری</h2>
            <span class="badge badge-admin">محل اتصال به بک‌اند</span>
        </header>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="order-customer-name">نام مشتری</label>
                <input type="text" class="form-input" id="order-customer-name" value="سارا محمدی">
            </div>
            <div class="form-group">
                <label class="form-label" for="order-customer-phone">شماره موبایل</label>
                <input type="tel" class="form-input" id="order-customer-phone" value="۰۹۱۲۳۴۵۶۷۸۹" dir="ltr">
            </div>
            <div class="form-group">
                <label class="form-label" for="order-customer-email">ایمیل (اختیاری)</label>
                <input type="email" class="form-input" id="order-customer-email" placeholder="name@shop.test" dir="ltr">
            </div>
            <div class="form-group">
                <label class="form-label" for="order-kind">نوع</label>
                <select class="form-select" id="order-kind">
                    <option>سفارش</option>
                    <option>فاکتور قابل پرداخت</option>
                </select>
            </div>
            <div class="form-group is-full">
                <label class="form-label" for="order-address">آدرس ارسال</label>
                <input type="text" class="form-input" id="order-address" value="تهران، خیابان نمونه، پلاک ۱۲، واحد ۴">
            </div>
        </div>
    </section>

    {{-- Items editor --}}
    <section class="card form-card">
        <header class="card-head">
            <h2>کالاهای سفارش</h2>
            <button type="button" class="btn btn-soft" data-add-item>افزودن کالا</button>
        </header>
        <div class="order-items-editor" data-order-items>
            <div class="order-item-row">
                <select class="form-select" aria-label="کالا">
                    <option>کیبورد مکانیکال گیمینگ</option>
                    <option>پاوربانک ۲۰٬۰۰۰ میلی‌آمپر</option>
                    <option>هدفون بی‌سیم</option>
                    <option>ساعت هوشمند</option>
                </select>
                <input type="number" class="form-input" value="1" min="1" aria-label="تعداد" data-qty dir="ltr">
                <input type="number" class="form-input" value="1650000" min="0" step="1000" aria-label="قیمت واحد" data-price dir="ltr">
                <span class="row-total" data-row-total>۱٬۶۵۰٬۰۰۰ تومان</span>
                <button type="button" class="row-remove" data-remove-row aria-label="حذف کالا" title="حذف کالا">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>
            <div class="order-item-row">
                <select class="form-select" aria-label="کالا">
                    <option>پاوربانک ۲۰٬۰۰۰ میلی‌آمپر</option>
                    <option>کیبورد مکانیکال گیمینگ</option>
                    <option>هدفون بی‌سیم</option>
                    <option>ساعت هوشمند</option>
                </select>
                <input type="number" class="form-input" value="1" min="1" aria-label="تعداد" data-qty dir="ltr">
                <input type="number" class="form-input" value="520000" min="0" step="1000" aria-label="قیمت واحد" data-price dir="ltr">
                <span class="row-total" data-row-total>۵۲۰٬۰۰۰ تومان</span>
                <button type="button" class="row-remove" data-remove-row aria-label="حذف کالا" title="حذف کالا">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>
        </div>
    </section>

    {{-- Costs and note --}}
    <section class="card form-card">
        <header class="card-head">
            <h2>هزینه‌ها و یادداشت</h2>
        </header>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="order-shipping">هزینه ارسال (تومان)</label>
                <input type="number" class="form-input" id="order-shipping" value="85000" min="0" step="1000" dir="ltr" data-shipping>
            </div>
            <div class="form-group">
                <label class="form-label" for="order-discount">تخفیف (تومان)</label>
                <input type="number" class="form-input" id="order-discount" value="0" min="0" step="1000" dir="ltr" data-discount>
            </div>
            <div class="form-group is-full">
                <label class="form-label" for="order-note">یادداشت برای مشتری (اختیاری)</label>
                <textarea class="form-textarea" id="order-note" placeholder="مثلاً مهلت پرداخت یا توضیح فاکتور"></textarea>
            </div>
        </div>
        <div class="order-summary-bar">
            <div><span>جمع کالاها</span><b data-sum-items>۲٬۱۷۰٬۰۰۰ تومان</b></div>
            <div><span>هزینه ارسال</span><b data-sum-shipping>۸۵٬۰۰۰ تومان</b></div>
            <div><span>تخفیف</span><b data-sum-discount>۰ تومان</b></div>
            <div class="is-total"><span>مبلغ قابل پرداخت</span><b data-sum-total>۲٬۲۵۵٬۰۰۰ تومان</b></div>
        </div>
        <div class="form-actions">
            <button type="button" class="btn btn-primary" data-toast="سفارش ثبت شد (فقط ظاهر)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>
                ذخیره سفارش
            </button>
            <button type="button" class="btn btn-soft" data-toast="فاکتور صادر شد (فقط ظاهر)">ذخیره و صدور فاکتور</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline">انصراف</a>
        </div>
    </section>

    {{-- Row template for new items --}}
    <template id="order-item-template">
        <div class="order-item-row">
            <select class="form-select" aria-label="کالا">
                <option>هدفون بی‌سیم</option>
                <option>ساعت هوشمند</option>
                <option>کیبورد مکانیکال گیمینگ</option>
                <option>پاوربانک ۲۰٬۰۰۰ میلی‌آمپر</option>
            </select>
            <input type="number" class="form-input" value="1" min="1" aria-label="تعداد" data-qty dir="ltr">
            <input type="number" class="form-input" value="1250000" min="0" step="1000" aria-label="قیمت واحد" data-price dir="ltr">
            <span class="row-total" data-row-total>۱٬۲۵۰٬۰۰۰ تومان</span>
            <button type="button" class="row-remove" data-remove-row aria-label="حذف کالا" title="حذف کالا">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
    </template>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_order-create.js') }}" defer></script>
@endpush
