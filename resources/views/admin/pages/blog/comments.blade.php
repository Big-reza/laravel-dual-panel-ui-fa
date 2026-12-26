@extends('admin.layouts.panel')

@section('title', 'دیدگاه‌های وبلاگ')
@section('page-title', 'دیدگاه‌های وبلاگ')
@section('page-subtitle', 'بررسی و تأیید نظرات کاربران')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_blog.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">دیدگاه‌های وبلاگ</h1>
            <p class="page-subtitle">دیدگاه‌های در انتظار تأیید و تأییدشده</p>
        </div>
        <div class="toolbar">
            <a href="{{ route('admin.blog.categories') }}" class="btn btn-outline">دسته‌بندی‌ها</a>
            <a href="{{ route('admin.blog.index') }}" class="btn btn-outline">همه نوشته‌ها</a>
        </div>
    </div>

    <section class="card">
        <header class="card-head">
            <h2>همه دیدگاه‌ها</h2>
            <div class="filter-tabs" data-comment-tabs>
                <button type="button" class="filter-tab is-active" data-filter="all">همه</button>
                <button type="button" class="filter-tab" data-filter="pending">در انتظار تأیید</button>
                <button type="button" class="filter-tab" data-filter="approved">تأییدشده</button>
            </div>
        </header>

        <div class="comment-list">
            <article class="comment-row" data-comment-row data-status="pending">
                <div class="comment-row-head">
                    <div class="comment-author">
                        <span class="avatar">ع</span>
                        <div>
                            <strong>علی رضایی</strong>
                            <small>۱۴۰۵/۱۰/۰۳ · ساعت ۱۴:۲۰</small>
                        </div>
                    </div>
                    <span class="badge badge-warning">در انتظار تأیید</span>
                </div>
                <span class="comment-post">مقاله: راهنمای کامل خرید آنلاین</span>
                <p class="comment-text">خیلی مفید بود، مخصوصاً بخش مربوط به بررسی گارانتی قبل از خرید.</p>
                <div class="table-actions">
                    <button type="button" class="btn btn-soft" data-toast="دیدگاه تأیید شد (فقط ظاهر)">تأیید</button>
                    <button type="button" class="btn btn-outline" data-toast="دیدگاه رد شد (فقط ظاهر)">رد کردن</button>
                </div>
            </article>

            <article class="comment-row" data-comment-row data-status="pending">
                <div class="comment-row-head">
                    <div class="comment-author">
                        <span class="avatar">م</span>
                        <div>
                            <strong>مریم احمدی</strong>
                            <small>۱۴۰۵/۱۰/۰۳ · ساعت ۱۰:۰۵</small>
                        </div>
                    </div>
                    <span class="badge badge-warning">در انتظار تأیید</span>
                </div>
                <span class="comment-post">مقاله: چطور هدفون مناسب سفر انتخاب کنیم؟</span>
                <p class="comment-text">ممنون از مقاله خوبتون. لطفاً درباره بسته‌بندی ارسال هم مطلب بگذارید.</p>
                <div class="table-actions">
                    <button type="button" class="btn btn-soft" data-toast="دیدگاه تأیید شد (فقط ظاهر)">تأیید</button>
                    <button type="button" class="btn btn-outline" data-toast="دیدگاه رد شد (فقط ظاهر)">رد کردن</button>
                </div>
            </article>

            <article class="comment-row" data-comment-row data-status="approved">
                <div class="comment-row-head">
                    <div class="comment-author">
                        <span class="avatar">س</span>
                        <div>
                            <strong>سارا کریمی</strong>
                            <small>۱۴۰۵/۰۹/۲۹ · ساعت ۱۸:۴۰</small>
                        </div>
                    </div>
                    <span class="badge badge-success">تأییدشده</span>
                </div>
                <span class="comment-post">مقاله: ۵ ویژگی مهم ساعت هوشمند</span>
                <p class="comment-text">اطلاعات خوبی داشت. بخش مربوط به عمر باتری خیلی کاربردی بود.</p>
                <div class="table-actions">
                    <button type="button" class="btn btn-outline" data-toast="نمایش پاسخ فقط ظاهر است">پاسخ</button>
                    <button type="button" class="btn btn-outline" data-toast="دیدگاه حذف شد (فقط ظاهر)" style="color: #b3382d; border-color: #efcac5;">حذف</button>
                </div>
            </article>

            <article class="comment-row" data-comment-row data-status="approved">
                <div class="comment-row-head">
                    <div class="comment-author">
                        <span class="avatar">ر</span>
                        <div>
                            <strong>رضا مرادی</strong>
                            <small>۱۴۰۵/۰۹/۲۵ · ساعت ۰۹:۱۵</small>
                        </div>
                    </div>
                    <span class="badge badge-success">تأییدشده</span>
                </div>
                <span class="comment-post">مقاله: راهنمای نگهداری از پاوربانک</span>
                <p class="comment-text">تجربه شخصی من هم همین بود؛ بعد از رعایت این نکات عمر باتری بیشتر شد.</p>
                <div class="table-actions">
                    <button type="button" class="btn btn-outline" data-toast="نمایش پاسخ فقط ظاهر است">پاسخ</button>
                    <button type="button" class="btn btn-outline" data-toast="دیدگاه حذف شد (فقط ظاهر)" style="color: #b3382d; border-color: #efcac5;">حذف</button>
                </div>
            </article>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_blog.js') }}" defer></script>
@endpush
