@extends('panel.layouts.panel')

@section('title', 'تیکت‌های پشتیبانی')
@section('page-title', 'تیکت‌های پشتیبانی')
@section('page-subtitle', 'پیگیری درخواست‌ها و گفتگو با پشتیبانی')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_tickets.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">تیکت‌های پشتیبانی</h1>
            <p class="page-subtitle">لیست درخواست‌های ثبت‌شده شما</p>
        </div>
        <a href="{{ route('panel.tickets.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            ثبت تیکت جدید
        </a>
    </div>

    <section class="card">
        <header class="card-head">
            <h2>همه تیکت‌ها</h2>
            <div class="toolbar">
                <input type="search" class="toolbar-search" placeholder="جستجوی موضوع یا کد تیکت..." aria-label="جستجوی تیکت" data-tickets-search>
            </div>
        </header>

        <div class="toolbar tickets-filters">
            <div class="filter-tabs" data-tickets-tabs>
                <button type="button" class="filter-tab is-active" data-filter="all">همه</button>
                <button type="button" class="filter-tab" data-filter="open">در انتظار پاسخ</button>
                <button type="button" class="filter-tab" data-filter="answered">پاسخ داده‌شده</button>
                <button type="button" class="filter-tab" data-filter="closed">بسته‌شده</button>
            </div>
            <span class="badge badge-users">۴ تیکت</span>
        </div>

        <div class="ticket-list" data-tickets-list>
            <a href="{{ route('panel.tickets.show', ['id' => 1]) }}" class="ticket-row" data-status="open">
                <span class="ticket-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                </span>
                <span class="ticket-info">
                    <strong>سفارش من هنوز ارسال نشده است</strong>
                    <small><span class="ticket-code">TK-1045</span> · آخرین پیام: ۲ ساعت پیش</small>
                </span>
                <span class="ticket-meta">
                    <span class="ticket-priority high">فوری</span>
                    <span class="badge badge-warning">در انتظار پاسخ</span>
                </span>
                <svg class="ticket-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </a>

            <a href="{{ route('panel.tickets.show', ['id' => 1]) }}" class="ticket-row" data-status="answered">
                <span class="ticket-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                </span>
                <span class="ticket-info">
                    <strong>درخواست تغییر آدرس ارسال</strong>
                    <small><span class="ticket-code">TK-1038</span> · آخرین پیام: دیروز</small>
                </span>
                <span class="ticket-meta">
                    <span class="ticket-priority normal">عادی</span>
                    <span class="badge badge-success">پاسخ داده‌شده</span>
                </span>
                <svg class="ticket-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </a>

            <a href="{{ route('panel.tickets.show', ['id' => 1]) }}" class="ticket-row" data-status="answered">
                <span class="ticket-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                </span>
                <span class="ticket-info">
                    <strong>سوال درباره گارانتی هدفون</strong>
                    <small><span class="ticket-code">TK-1021</span> · آخرین پیام: ۳ روز پیش</small>
                </span>
                <span class="ticket-meta">
                    <span class="ticket-priority low">کم</span>
                    <span class="badge badge-success">پاسخ داده‌شده</span>
                </span>
                <svg class="ticket-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </a>

            <a href="{{ route('panel.tickets.show', ['id' => 1]) }}" class="ticket-row" data-status="closed">
                <span class="ticket-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                </span>
                <span class="ticket-info">
                    <strong>درخواست فاکتور رسمی</strong>
                    <small><span class="ticket-code">TK-0995</span> · آخرین پیام: ۱۴۰۵/۰۹/۱۰</small>
                </span>
                <span class="ticket-meta">
                    <span class="ticket-priority normal">عادی</span>
                    <span class="badge badge-users">بسته‌شده</span>
                </span>
                <svg class="ticket-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </a>
        </div>

        <div class="empty-state" data-tickets-empty hidden>
            <span class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
            </span>
            <strong>تیکتی پیدا نشد</strong>
            <span>عبارت جستجو یا فیلتر را تغییر دهید.</span>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/user_tickets.js') }}" defer></script>
@endpush
