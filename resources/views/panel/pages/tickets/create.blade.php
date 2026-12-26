@extends('panel.layouts.panel')

@section('title', 'ثبت تیکت جدید')
@section('page-title', 'ثبت تیکت جدید')
@section('page-subtitle', 'ارسال درخواست به پشتیبانی')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_tickets.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">ثبت تیکت جدید</h1>
            <p class="page-subtitle">مشکل یا سوال خود را توضیح دهید تا پشتیبانی پاسخ دهد</p>
        </div>
        <a href="{{ route('panel.tickets.index') }}" class="btn btn-outline">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M11 18l-6-6 6-6"/>
            </svg>
            بازگشت به لیست تیکت‌ها
        </a>
    </div>

    <section class="card form-card">
        <header class="card-head">
            <h2>اطلاعات تیکت</h2>
            <span class="badge badge-users">ظاهر آماده برای اتصال</span>
        </header>

        <div class="ticket-form-grid">
            <div class="form-group">
                <label class="form-label" for="tk-department">بخش مربوطه</label>
                <select class="form-select" id="tk-department">
                    <option>پیگیری سفارش</option>
                    <option>پرداخت و فاکتور</option>
                    <option>مرجوعی و بازگشت کالا</option>
                    <option>گارانتی و خدمات پس از فروش</option>
                    <option>پیشنهاد و انتقاد</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="tk-priority">اولویت</label>
                <select class="form-select" id="tk-priority">
                    <option>عادی</option>
                    <option>فوری</option>
                    <option>کم</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="tk-order">شماره سفارش (اختیاری)</label>
                <input class="form-input" type="text" id="tk-order" placeholder="مثلاً ۱۰۲۵" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label" for="tk-phone">شماره تماس (اختیاری)</label>
                <input class="form-input" type="tel" id="tk-phone" placeholder="۰۹۱۲۳۴۵۶۷۸۹" dir="ltr">
            </div>

            <div class="form-group is-full">
                <label class="form-label" for="tk-subject">موضوع تیکت</label>
                <input class="form-input" type="text" id="tk-subject" placeholder="مثلاً: سفارش من هنوز ارسال نشده است">
            </div>

            <div class="form-group is-full">
                <label class="form-label" for="tk-message">شرح درخواست</label>
                <textarea class="form-textarea" id="tk-message" placeholder="جزئیات مشکل یا درخواست خود را بنویسید..."></textarea>
                <span class="form-hint">هرچه توضیح کامل‌تر باشد، پشتیبانی سریع‌تر می‌تواند کمک کند.</span>
            </div>

            <div class="form-group is-full">
                <label class="form-label">پیوست (اختیاری)</label>
                <label class="ticket-upload">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <path d="M17 8l-5-5-5 5"/>
                        <path d="M12 3v12"/>
                    </svg>
                    <span>فایل یا تصویر را انتخاب کنید</span>
                    <input type="file" multiple accept=".jpg,.jpeg,.png,.webp,.mp4,.mov" aria-label="انتخاب فایل پیوست">
                </label>
                <span class="ticket-upload-note">حداکثر ۴ فایل، هر فایل تا ۲۰ مگابایت (JPG، PNG، WebP، MP4، MOV)</span>
            </div>
        </div>

        <div class="form-actions">
            <button type="button" class="btn btn-primary" data-toast="تیکت ثبت شد (فقط ظاهر)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 2L11 13"/>
                    <path d="M22 2l-7 20-4-9-9-4z"/>
                </svg>
                ارسال تیکت
            </button>
            <a href="{{ route('panel.tickets.index') }}" class="btn btn-outline">انصراف</a>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection
