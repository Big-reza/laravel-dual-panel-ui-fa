@extends('admin.layouts.panel')

@section('title', 'تنظیمات')
@section('page-title', 'تنظیمات')
@section('page-subtitle', 'تنظیمات عمومی فروشگاه')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">تنظیمات فروشگاه</h1>
            <p class="page-subtitle">اطلاعات پایه و تنظیمات عمومی فروشگاه</p>
        </div>
        <span class="badge badge-admin">محل اتصال به بک‌اند</span>
    </div>

    <section class="card form-card">
        <header class="card-head">
            <h2>اطلاعات فروشگاه</h2>
        </header>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="settings-name">نام فروشگاه</label>
                <input type="text" class="form-input" id="settings-name" value="فروشگاه من">
            </div>

            <div class="form-group">
                <label class="form-label" for="settings-email">ایمیل پشتیبانی</label>
                <input type="email" class="form-input" id="settings-email" value="support@shop.test" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label" for="settings-phone">شماره تماس</label>
                <input type="tel" class="form-input" id="settings-phone" value="۰۲۱-۱۲۳۴۵۶۷۸" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label" for="settings-currency">واحد پول</label>
                <select class="form-select" id="settings-currency">
                    <option>تومان</option>
                    <option>ریال</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="settings-status">وضعیت فروشگاه</label>
                <select class="form-select" id="settings-status">
                    <option>باز</option>
                    <option>موقتاً بسته</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="settings-shipping">هزینه ارسال (تومان)</label>
                <input type="text" class="form-input" id="settings-shipping" value="۵۰٬۰۰۰">
            </div>

            <div class="form-group is-full">
                <label class="form-label" for="settings-address">آدرس فروشگاه</label>
                <textarea class="form-textarea" id="settings-address">تهران، خیابان نمونه، پلاک ۱۲</textarea>
            </div>
        </div>

        <div class="form-actions">
            <button type="button" class="btn btn-primary" data-toast="تنظیمات ذخیره شد (فقط ظاهر)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12l5 5L20 7"/>
                </svg>
                ذخیره تنظیمات
            </button>
            <button type="reset" class="btn btn-outline">بازگردانی</button>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection
