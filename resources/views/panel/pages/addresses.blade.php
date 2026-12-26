@extends('panel.layouts.panel')

@section('title', 'آدرس‌های من')
@section('page-title', 'آدرس‌های من')
@section('page-subtitle', 'نشانی‌های ارسال سفارش')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_addresses.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">آدرس‌های من</h1>
            <p class="page-subtitle">آدرس پیش‌فرض در اولین مرحله ثبت سفارش انتخاب می‌شود</p>
        </div>
        <span class="badge badge-users"><span data-address-count>۲</span> آدرس</span>
    </div>

    <div class="address-grid" data-address-grid>
        {{-- Sample addresses for the appearance only --}}
        <article class="card address-card is-default" data-address-card>
            <div class="address-head">
                <strong>خانه</strong>
                <span class="badge badge-users" data-address-default-badge>پیش‌فرض</span>
            </div>
            <span class="address-meta">کاربر نمونه · ۰۹۱۲۳۴۵۶۷۸۹</span>
            <p class="address-text">تهران، خیابان نمونه، پلاک ۱۲، واحد ۴</p>
            <span class="address-meta">کد پستی: ۱۹۸۷۶۵۴۳۲۱</span>
            <div class="address-actions">
                <button type="button" class="btn btn-soft btn-sm" data-toast="ویرایش آدرس (فقط ظاهر)">ویرایش</button>
                <button type="button" class="btn btn-outline btn-sm is-hidden" data-address-default>انتخاب پیش‌فرض</button>
                <button type="button" class="btn btn-outline btn-sm danger" data-address-remove>حذف</button>
            </div>
        </article>

        <article class="card address-card" data-address-card>
            <div class="address-head">
                <strong>محل کار</strong>
                <span class="badge badge-users" data-address-default-badge hidden>پیش‌فرض</span>
            </div>
            <span class="address-meta">کاربر نمونه · ۰۹۱۲۳۴۵۶۷۸۹</span>
            <p class="address-text">تهران، میدان نمونه، خیابان دوم، پلاک ۵، طبقه ۲</p>
            <span class="address-meta">کد پستی: ۱۵۶۷۸۹۰۱۲۳</span>
            <div class="address-actions">
                <button type="button" class="btn btn-soft btn-sm" data-toast="ویرایش آدرس (فقط ظاهر)">ویرایش</button>
                <button type="button" class="btn btn-outline btn-sm" data-address-default>انتخاب پیش‌فرض</button>
                <button type="button" class="btn btn-outline btn-sm danger" data-address-remove>حذف</button>
            </div>
        </article>
    </div>

    <div class="card">
        <div class="empty-state" data-address-empty hidden>
            <span class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 21s-7-6-7-11a7 7 0 0 1 14 0c0 5-7 11-7 11z"/>
                    <circle cx="12" cy="10" r="2"/>
                </svg>
            </span>
            <strong>هنوز آدرسی ثبت نکرده‌اید</strong>
            <span>برای ثبت سفارش، حداقل یک آدرس اضافه کنید.</span>
        </div>
    </div>

    {{-- Add address --}}
    <details class="card form-card address-form" data-address-form>
        <summary class="address-form-head">
            <span>
                <strong>افزودن آدرس جدید</strong>
                <small>نشانی دریافت سفارش را وارد کنید</small>
            </span>
            <span class="address-plus">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            </span>
        </summary>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="address-title">عنوان</label>
                <input type="text" class="form-input" id="address-title" placeholder="مثلاً خانه" data-address-input="title">
            </div>
            <div class="form-group">
                <label class="form-label" for="address-receiver">نام گیرنده</label>
                <input type="text" class="form-input" id="address-receiver" value="کاربر نمونه" data-address-input="receiver">
            </div>
            <div class="form-group">
                <label class="form-label" for="address-phone">شماره موبایل</label>
                <input type="tel" class="form-input" id="address-phone" value="۰۹۱۲۳۴۵۶۷۸۹" dir="ltr" data-address-input="phone">
            </div>
            <div class="form-group">
                <label class="form-label" for="address-postal">کد پستی</label>
                <input type="text" class="form-input" id="address-postal" placeholder="۱۰ رقم" dir="ltr" data-address-input="postal">
            </div>
            <div class="form-group is-full">
                <label class="form-label" for="address-text">نشانی کامل</label>
                <textarea class="form-textarea" id="address-text" placeholder="استان، شهر، خیابان، پلاک و واحد" data-address-input="text"></textarea>
            </div>
        </div>
        <div class="form-actions">
            <button type="button" class="btn btn-primary" data-address-save>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>
                ذخیره آدرس
            </button>
            <button type="button" class="btn btn-outline" data-address-cancel>انصراف</button>
        </div>
    </details>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/user_addresses.js') }}" defer></script>
@endpush
