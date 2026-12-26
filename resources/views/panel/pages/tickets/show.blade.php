@extends('panel.layouts.panel')

@section('title', 'جزئیات تیکت')
@section('page-title', 'جزئیات تیکت')
@section('page-subtitle', 'گفتگو با پشتیبانی')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_tickets.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">گفتگوی تیکت</h1>
            <p class="page-subtitle">پاسخ خود را بنویسید و گفتگو را ادامه دهید</p>
        </div>
        <a href="{{ route('panel.tickets.index') }}" class="btn btn-outline">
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
                    <small><span class="ticket-code">TK-1045</span> · ثبت‌شده در ۱۴۰۵/۱۰/۰۳ · بخش پیگیری سفارش</small>
                </div>
                <div class="ticket-detail-meta">
                    <span class="ticket-priority high">فوری</span>
                    <span class="badge badge-warning">در انتظار پاسخ</span>
                </div>
            </header>

            <div class="thread" data-thread>
                <div class="thread-msg">
                    <div class="msg-bubble">
                        سلام، سفارش من با شماره ۱۰۲۵ چند روز پیش ثبت شده اما هنوز وضعیت آن تغییر نکرده است. امکانش هست بررسی کنید؟
                    </div>
                    <div class="msg-meta">
                        <span class="msg-author">شما</span>
                        <span>۱۴۰۵/۱۰/۰۳ · ساعت ۱۱:۳۰</span>
                        <button type="button" class="msg-reply" data-reply-to>پاسخ</button>
                    </div>
                </div>

                <div class="thread-msg is-me">
                    <div class="msg-bubble">
                        سلام، وقت بخیر. سفارش شما امروز آماده ارسال می‌شود. کد رهگیری پس از تحویل به پست برای شما پیامک خواهد شد.
                    </div>
                    <div class="msg-meta">
                        <span class="msg-author">پشتیبانی فروشگاه</span>
                        <span>۱۴۰۵/۱۰/۰۳ · ساعت ۱۳:۱۰</span>
                        <button type="button" class="msg-reply" data-reply-to>پاسخ</button>
                    </div>
                    <span class="thread-attachment">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21.4 11.1l-9.2 9.2a5.5 5.5 0 0 1-7.8-7.8l9.2-9.2a3.7 3.7 0 0 1 5.2 5.2l-9.2 9.2a1.8 1.8 0 0 1-2.6-2.6l8.5-8.5"/>
                        </svg>
                        رسید_بسته‌بندی.jpg
                    </span>
                </div>

                <div class="thread-msg">
                    <div class="msg-bubble">
                        ممنون از پیگیری شما. منتظر کد رهگیری هستم.
                    </div>
                    <div class="msg-meta">
                        <span class="msg-author">شما</span>
                        <span>۱۴۰۵/۱۰/۰۳ · ساعت ۱۴:۰۵</span>
                        <button type="button" class="msg-reply" data-reply-to>پاسخ</button>
                    </div>
                </div>
            </div>

            {{-- Resolve notice --}}
            <div class="ticket-resolve">
                <span class="ticket-resolve-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12l5 5L20 7"/>
                    </svg>
                </span>
                <div class="ticket-resolve-text">
                    <strong>آیا مشکل شما برطرف شده است؟</strong>
                    <span>اگر پاسخ دریافت کردید، تیکت را حل‌شده اعلام کنید.</span>
                </div>
                <button type="button" class="btn btn-primary" data-toast="تیکت به عنوان حل‌شده ثبت شد (فقط ظاهر)">مشکلم حل شد</button>
            </div>

            <form class="reply-box" data-reply-form>
                <div class="reply-bar" data-reply-bar hidden>
                    <span class="reply-bar-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 14L4 9l5-5"/>
                            <path d="M4 9h10a6 6 0 0 1 6 6v4"/>
                        </svg>
                    </span>
                    <span class="reply-bar-text">پاسخ به: <b data-reply-quote></b></span>
                    <button type="button" class="reply-bar-close" data-reply-cancel aria-label="حذف پاسخ نقل‌قول">×</button>
                </div>

                <div class="form-group">
                    <label class="form-label" for="tk-reply">پاسخ شما</label>
                    <textarea class="form-textarea" id="tk-reply" placeholder="پاسخ خود را بنویسید..."></textarea>
                </div>
                <div class="reply-actions">
                    <label class="btn btn-outline" style="cursor: pointer;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21.4 11.1l-9.2 9.2a5.5 5.5 0 0 1-7.8-7.8l9.2-9.2a3.7 3.7 0 0 1 5.2 5.2l-9.2 9.2a1.8 1.8 0 0 1-2.6-2.6l8.5-8.5"/>
                        </svg>
                        پیوست فایل
                        <input type="file" hidden data-reply-file aria-label="انتخاب فایل پیوست">
                    </label>

                    <details class="emoji-picker">
                        <summary aria-label="انتخاب شکلک">🙂</summary>
                        <div class="emoji-list">
                            <button type="button" data-emoji="😊">😊</button>
                            <button type="button" data-emoji="👍">👍</button>
                            <button type="button" data-emoji="🙏">🙏</button>
                            <button type="button" data-emoji="❤️">❤️</button>
                            <button type="button" data-emoji="😢">😢</button>
                            <button type="button" data-emoji="🔥">🔥</button>
                        </div>
                    </details>

                    <span class="reply-file" data-reply-filename hidden></span>
                    <button type="submit" class="btn btn-primary">ارسال پاسخ</button>
                </div>
            </form>
        </section>

        <aside class="ticket-side">
            <section class="card">
                <header class="card-head">
                    <h2>اطلاعات تیکت</h2>
                </header>
                <div class="ticket-info-list">
                    <div><span>کد تیکت</span><strong class="ticket-code">TK-1045</strong></div>
                    <div><span>بخش</span><strong>پیگیری سفارش</strong></div>
                    <div><span>اولویت</span><strong>فوری</strong></div>
                    <div><span>وضعیت</span><strong>در انتظار پاسخ</strong></div>
                    <div><span>شماره سفارش</span><strong>#۱۰۲۵</strong></div>
                    <div><span>تاریخ ثبت</span><strong>۱۴۰۵/۱۰/۰۳</strong></div>
                </div>
            </section>

            <section class="card">
                <header class="card-head">
                    <h2>اقدامات</h2>
                </header>
                <div class="form-actions">
                    <button type="button" class="btn btn-outline" data-toast="تیکت بسته شد (فقط ظاهر)">بستن تیکت</button>
                    <a href="{{ route('panel.tickets.index') }}" class="btn btn-soft">لیست تیکت‌ها</a>
                </div>
            </section>
        </aside>
    </div>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/user_tickets.js') }}" defer></script>
@endpush
