@extends('admin.layouts.panel')

@section('title', 'افزودن کاربر')
@section('page-title', 'افزودن کاربر')
@section('page-subtitle', 'ساخت حساب کاربری جدید')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">افزودن کاربر</h1>
            <p class="page-subtitle">اطلاعات کاربر جدید را وارد کنید</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M11 18l-6-6 6-6"/>
            </svg>
            بازگشت به لیست
        </a>
    </div>

    <section class="card form-card">
        <header class="card-head">
            <h2>اطلاعات کاربر</h2>
            <span class="badge badge-admin">محل اتصال به بک‌اند</span>
        </header>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="user-name">نام و نام خانوادگی</label>
                <input type="text" class="form-input" id="user-name" placeholder="مثلاً سارا محمدی">
            </div>

            <div class="form-group">
                <label class="form-label" for="user-username">نام کاربری</label>
                <input type="text" class="form-input" id="user-username" placeholder="sara" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label" for="user-email">ایمیل</label>
                <input type="email" class="form-input" id="user-email" placeholder="name@shop.test" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label" for="user-phone">شماره موبایل</label>
                <input type="tel" class="form-input" id="user-phone" placeholder="۰۹۱۲۳۴۵۶۷۸۹" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label" for="user-role">نقش</label>
                <select class="form-select" id="user-role">
                    <option>مدیر کل</option>
                    <option>مدیر فروش</option>
                    <option>پشتیبانی</option>
                    <option>انباردار</option>
                    <option>کاربر</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="user-status">وضعیت</label>
                <select class="form-select" id="user-status">
                    <option>فعال</option>
                    <option>غیرفعال</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="user-password">رمز عبور</label>
                <input type="password" class="form-input" id="user-password" placeholder="حداقل ۸ کاراکتر" dir="ltr">
                <span class="form-hint">رمز عبور را برای کاربر ارسال کنید.</span>
            </div>

            <div class="form-group">
                <label class="form-label" for="user-password-confirm">تکرار رمز عبور</label>
                <input type="password" class="form-input" id="user-password-confirm" placeholder="تکرار رمز عبور" dir="ltr">
            </div>

            <div class="form-group is-full">
                <label class="form-label" for="user-note">توضیحات</label>
                <textarea class="form-textarea" id="user-note" placeholder="توضیح اختیاری درباره کاربر"></textarea>
            </div>
        </div>

        <div class="form-actions">
            <button type="button" class="btn btn-primary" data-toast="کاربر ذخیره شد (فقط ظاهر)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12l5 5L20 7"/>
                </svg>
                ذخیره کاربر
            </button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline">انصراف</a>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection
