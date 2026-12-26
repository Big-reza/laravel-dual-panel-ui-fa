@extends('admin.layouts.panel')

@section('title', 'مشاهده تیکت')
@section('page-title', 'مشاهده تیکت')
@section('page-subtitle', 'گفتگو با کاربر')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_tickets.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">جزئیات تیکت</h1>
            <p class="page-subtitle">پاسخ به درخواست کاربر</p>
        </div>
        <a href="{{ route('admin.tickets.index') }}" class="btn btn-outline">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M11 18l-6-6 6-6"/>
            </svg>
            بازگشت به لیست تیکت‌ها
        </a>
    </div>

    <div class="ticket-layout">
        <section class="card">
            <header class="ticket-detail-head">
                <div>
                    <h2>سفارش من هنوز ارسال نشده است</h2>
                    <small>TK-1045 · بخش پیگیری سفارش · ثبت‌شده در ۱۴۰۵/۱۰/۰۳</small>
                </div>
                <div class="ticket-detail-meta">
                    <span class="priority-pill high">اولویت فوری</span>
                    <span class="badge badge-warning">در انتظار پاسخ</span>
                </div>
            </header>

            <div class="thread" data-thread>
                <div class="thread-msg">
                    <div class="msg-bubble">
                        سلام، سفارش من با شماره ۱۰۲۵ چند روز پیش ثبت شده اما هنوز وضعیت آن تغییر نکرده است. امکانش هست بررسی کنید؟
                    </div>
                    <div class="msg-meta">
                        <span class="msg-author">علی رضایی</span>
                        <span>۱۴۰۵/۱۰/۰۳ · ساعت ۱۱:۳۰</span>
                    </div>
                </div>

                <div class="thread-msg is-staff">
                    <div class="msg-bubble">
                        سلام، وقت بخیر. سفارش شما امروز آماده ارسال می‌شود. کد رهگیری پس از تحویل به پست برای شما پیامک خواهد شد.
                    </div>
                    <div class="msg-meta">
                        <span class="msg-author">پشتیبانی فروشگاه</span>
                        <span>۱۴۰۵/۱۰/۰۳ · ساعت ۱۳:۱۰</span>
                    </div>
                </div>

                <div class="thread-msg">
                    <div class="msg-bubble">
                        ممنون از پیگیری شما. منتظر کد رهگیری هستم.
                    </div>
                    <div class="msg-meta">
                        <span class="msg-author">علی رضایی</span>
                        <span>۱۴۰۵/۱۰/۰۳ · ساعت ۱۴:۰۵</span>
                    </div>
                    <span class="thread-attachment">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21.4 11.1l-9.2 9.2a5.5 5.5 0 0 1-7.8-7.8l9.2-9.2a3.7 3.7 0 0 1 5.2 5.2l-9.2 9.2a1.8 1.8 0 0 1-2.6-2.6l8.5-8.5"/>
                        </svg>
                        فاکتور-سفارش.pdf
                    </span>
                </div>
            </div>

            <form class="reply-box" data-reply-form>
                <div class="form-group">
                    <label class="form-label" for="admin-ticket-reply">پاسخ پشتیبانی</label>
                    <textarea class="form-textarea" id="admin-ticket-reply" placeholder="پاسخ خود را بنویسید..."></textarea>
                </div>
                <div class="reply-actions">
                    <label class="btn btn-outline" style="cursor: pointer;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21.4 11.1l-9.2 9.2a5.5 5.5 0 0 1-7.8-7.8l9.2-9.2a3.7 3.7 0 0 1 5.2 5.2l-9.2 9.2a1.8 1.8 0 0 1-2.6-2.6l8.5-8.5"/>
                        </svg>
                        پیوست فایل
                        <input type="file" hidden aria-label="انتخاب فایل پیوست">
                    </label>
                    <button type="submit" class="btn btn-primary">ارسال پاسخ</button>
                </div>
            </form>
        </section>

        <aside class="ticket-side">
            <section class="card">
                <div class="user-box">
                    <span class="avatar">ع</span>
                    <strong>علی رضایی</strong>
                    <small>ali@shop.test</small>
                    <div class="user-facts">
                        <span>شماره تماس: ۰۹۱۲۳۴۵۶۷۸۹</span>
                        <span>تعداد سفارش‌ها: ۷ سفارش</span>
                        <span>تاریخ عضویت: ۱۴۰۴/۰۵/۱۲</span>
                    </div>
                </div>
            </section>

            <section class="card">
                <header class="card-head">
                    <h2>اطلاعات تیکت</h2>
                </header>
                <div class="ticket-info-list">
                    <div><span>کد تیکت</span><strong>TK-1045</strong></div>
                    <div><span>بخش</span><strong>پیگیری سفارش</strong></div>
                    <div><span>شماره سفارش</span><strong>#۱۰۲۵</strong></div>
                    <div><span>اولویت</span><strong>فوری</strong></div>
                    <div><span>وضعیت</span><strong>در انتظار پاسخ</strong></div>
                </div>
            </section>

            <section class="card">
                <header class="card-head">
                    <h2>تغییر وضعیت</h2>
                </header>
                <div class="form-grid" style="padding: 16px 20px;">
                    <div class="form-group is-full">
                        <label class="form-label" for="ticket-status">وضعیت تیکت</label>
                        <select class="form-select" id="ticket-status">
                            <option>در انتظار پاسخ</option>
                            <option>پاسخ داده‌شده</option>
                            <option>بسته‌شده</option>
                        </select>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-primary" data-toast="وضعیت تیکت به‌روز شد (فقط ظاهر)">ذخیره وضعیت</button>
                </div>
            </section>
        </aside>
    </div>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_tickets.js') }}" defer></script>
@endpush
