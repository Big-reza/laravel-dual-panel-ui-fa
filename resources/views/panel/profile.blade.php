@extends('panel.layouts.panel')

@section('title', 'ویرایش حساب')
@section('page-title', 'ویرایش حساب')
@section('page-subtitle', 'اطلاعات حساب کاربری شما')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">ویرایش حساب</h1>
            <p class="page-subtitle">اطلاعات شخصی و رمز عبور خود را به‌روز کنید</p>
        </div>
        <span class="badge badge-users">محل اتصال به بک‌اند</span>
    </div>

    <section class="card form-card">
        <header class="card-head">
            <h2>اطلاعات شخصی</h2>
        </header>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="profile-name">نام و نام خانوادگی</label>
                <input type="text" class="form-input" id="profile-name" value="کاربر مهمان">
            </div>

            <div class="form-group">
                <label class="form-label" for="profile-phone">شماره موبایل</label>
                <input type="tel" class="form-input" id="profile-phone" value="۰۹۱۲۳۴۵۶۷۸۹" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label" for="profile-email">ایمیل</label>
                <input type="email" class="form-input" id="profile-email" placeholder="name@shop.test" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label" for="profile-birth">تاریخ تولد</label>
                <input type="text" class="form-input" id="profile-birth" placeholder="۱۳۷۰/۰۱/۰۱" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label" for="profile-postal">کد پستی</label>
                <input type="text" class="form-input" id="profile-postal" placeholder="۱۰ رقمی" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label" for="profile-city">شهر</label>
                <input type="text" class="form-input" id="profile-city" placeholder="تهران">
            </div>

            <div class="form-group is-full">
                <label class="form-label" for="profile-address">آدرس</label>
                <textarea class="form-textarea" id="profile-address" placeholder="آدرس کامل خود را وارد کنید"></textarea>
            </div>
        </div>

        <div class="form-actions">
            <button type="button" class="btn btn-primary" data-toast="اطلاعات حساب ذخیره شد (فقط ظاهر)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12l5 5L20 7"/>
                </svg>
                ذخیره تغییرات
            </button>
            <a href="{{ route('panel.dashboard') }}" class="btn btn-outline">انصراف</a>
        </div>
    </section>

    <section class="card form-card">
        <header class="card-head">
            <h2>تغییر رمز عبور</h2>
        </header>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="profile-password">رمز عبور جدید</label>
                <input type="password" class="form-input" id="profile-password" placeholder="حداقل ۸ کاراکتر" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label" for="profile-password-confirm">تکرار رمز عبور جدید</label>
                <input type="password" class="form-input" id="profile-password-confirm" placeholder="تکرار رمز عبور" dir="ltr">
            </div>
        </div>

        <div class="form-actions">
            <button type="button" class="btn btn-soft" data-toast="رمز عبور تغییر کرد (فقط ظاهر)">تغییر رمز عبور</button>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection
