@extends('admin.layouts.panel')

@section('title', 'نظرات محصولات')
@section('page-title', 'نظرات محصولات')
@section('page-subtitle', 'بررسی، تأیید و پاسخ به نظرات کاربران')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_blog.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_comments.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">نظرات محصولات</h1>
            <p class="page-subtitle">نظرات در انتظار تأیید، تأییدشده و ردشده</p>
        </div>
        <div class="toolbar">
            <a href="{{ route('admin.products.categories') }}" class="btn btn-outline">دسته‌بندی‌ها</a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline">همه محصولات</a>
        </div>
    </div>

    <section class="card">
        <header class="card-head">
            <h2>همه نظرات</h2>
            <div class="filter-tabs" data-comment-tabs>
                <button type="button" class="filter-tab is-active" data-filter="all">همه</button>
                <button type="button" class="filter-tab" data-filter="pending">در انتظار تأیید</button>
                <button type="button" class="filter-tab" data-filter="approved">تأییدشده</button>
                <button type="button" class="filter-tab" data-filter="rejected">ردشده</button>
            </div>
        </header>

        <div class="comment-list">
            <article class="comment-row" data-comment-row data-status="pending">
                <div class="comment-row-head">
                    <div class="comment-author">
                        <span class="avatar">ن</span>
                        <div>
                            <strong>نگار محمدی</strong>
                            <small>۱۴۰۵/۱۰/۰۳ · ساعت ۱۶:۱۵</small>
                        </div>
                    </div>
                    <span class="badge badge-warning">در انتظار تأیید</span>
                </div>
                <span class="comment-post">محصول: هدفون بی‌سیم ضد نویز مدل Pro</span>
                <div class="comment-rating" aria-label="امتیاز ۵ از ۵">★★★★★</div>
                <p class="comment-text">کیفیت ساخت و صدای هدفون واقعاً خوبه. بسته‌بندی هم سالم رسید و زودتر از موعد تحویل شد.</p>
                <div class="table-actions">
                    <button type="button" class="btn btn-soft" data-toast="نظر تأیید شد (فقط ظاهر)">تأیید</button>
                    <button type="button" class="btn btn-outline" data-toast="نظر رد شد (فقط ظاهر)">رد کردن</button>
                </div>
            </article>

            <article class="comment-row" data-comment-row data-status="pending">
                <div class="comment-row-head">
                    <div class="comment-author">
                        <span class="avatar">ک</span>
                        <div>
                            <strong>کامران شریفی</strong>
                            <small>۱۴۰۵/۱۰/۰۲ · ساعت ۰۹:۴۰</small>
                        </div>
                    </div>
                    <span class="badge badge-warning">در انتظار تأیید</span>
                </div>
                <span class="comment-post">محصول: ساعت هوشمند ورزشی</span>
                <div class="comment-rating" aria-label="امتیاز ۳ از ۵">★★★☆☆</div>
                <p class="comment-text">برای ورزش روزانه مناسبه اما باتری در حالت روشن بودن GPS زودتر از انتظارم خالی می‌شود.</p>
                <div class="table-actions">
                    <button type="button" class="btn btn-soft" data-toast="نظر تأیید شد (فقط ظاهر)">تأیید</button>
                    <button type="button" class="btn btn-outline" data-toast="نظر رد شد (فقط ظاهر)">رد کردن</button>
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
                <span class="comment-post">محصول: اسپیکر بلوتوثی قابل حمل</span>
                <div class="comment-rating" aria-label="امتیاز ۴ از ۵">★★★★☆</div>
                <p class="comment-text">برای فضای اتاق و بیرون‌گردی عالیه. عمر باتری حدود ۱۰ ساعت است.</p>
                <div class="table-actions">
                    <button type="button" class="btn btn-outline" data-toast="پاسخ مدیر ثبت شد (فقط ظاهر)">پاسخ</button>
                    <button type="button" class="btn btn-outline" data-toast="نظر حذف شد (فقط ظاهر)" style="color: #b3382d; border-color: #efcac5;">حذف</button>
                </div>
            </article>

            <article class="comment-row" data-comment-row data-status="rejected">
                <div class="comment-row-head">
                    <div class="comment-author">
                        <span class="avatar">م</span>
                        <div>
                            <strong>مهدی نوری</strong>
                            <small>۱۴۰۵/۰۹/۲۴ · ساعت ۲۰:۱۰</small>
                        </div>
                    </div>
                    <span class="badge badge-danger">ردشده</span>
                </div>
                <span class="comment-post">محصول: مبدل هدفون به USB-C</span>
                <div class="comment-rating" aria-label="امتیاز ۱ از ۵">★☆☆☆☆</div>
                <p class="comment-text">این نظر شامل لینک تبلیغاتی است.</p>
                <div class="table-actions">
                    <button type="button" class="btn btn-soft" data-toast="نظر تأیید شد (فقط ظاهر)">تأیید مجدد</button>
                    <button type="button" class="btn btn-outline" data-toast="نظر حذف شد (فقط ظاهر)" style="color: #b3382d; border-color: #efcac5;">حذف</button>
                </div>
            </article>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_blog.js') }}" defer></script>
@endpush
