@extends('admin.layouts.panel')

@section('title', 'تیکت‌های پشتیبانی')
@section('page-title', 'تیکت‌های پشتیبانی')
@section('page-subtitle', 'درخواست‌های کاربران')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_tickets.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">تیکت‌های پشتیبانی</h1>
            <p class="page-subtitle">لیست درخواست‌های ثبت‌شده توسط کاربران</p>
        </div>
        <span class="badge badge-admin">۵ تیکت</span>
    </div>

    <section class="card">
        <header class="card-head">
            <h2>همه تیکت‌ها</h2>
            <div class="toolbar">
                <input type="search" class="toolbar-search" placeholder="جستجوی موضوع، کاربر یا کد تیکت..." aria-label="جستجوی تیکت" data-admin-tickets-search>
            </div>
        </header>

        <div class="toolbar admin-tickets-filters">
            <div class="filter-tabs" data-admin-tickets-tabs>
                <button type="button" class="filter-tab is-active" data-filter="all">همه</button>
                <button type="button" class="filter-tab" data-filter="open">در انتظار پاسخ</button>
                <button type="button" class="filter-tab" data-filter="answered">پاسخ داده‌شده</button>
                <button type="button" class="filter-tab" data-filter="closed">بسته‌شده</button>
            </div>
        </div>

        <div class="table-wrap">
            <table class="table" id="admin-tickets-table">
                <thead>
                    <tr>
                        <th>تیکت</th>
                        <th>کاربر</th>
                        <th>بخش</th>
                        <th>اولویت</th>
                        <th>وضعیت</th>
                        <th>آخرین فعالیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr data-status="open">
                        <td>
                            <div class="ticket-subject-cell">
                                <span class="ticket-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                    </svg>
                                </span>
                                <span class="ticket-meta">
                                    <strong>سفارش من هنوز ارسال نشده است</strong>
                                    <small>TK-1045</small>
                                </span>
                            </div>
                        </td>
                        <td>
                            <div class="ticket-user-cell">
                                <span class="avatar">ع</span>
                                علی رضایی
                            </div>
                        </td>
                        <td>پیگیری سفارش</td>
                        <td><span class="priority-pill high">فوری</span></td>
                        <td><span class="badge badge-warning">در انتظار پاسخ</span></td>
                        <td>۲ ساعت پیش</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.tickets.show', ['id' => 1]) }}" class="table-link">مشاهده</a>
                            </div>
                        </td>
                    </tr>

                    <tr data-status="answered">
                        <td>
                            <div class="ticket-subject-cell">
                                <span class="ticket-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                    </svg>
                                </span>
                                <span class="ticket-meta">
                                    <strong>درخواست تغییر آدرس ارسال</strong>
                                    <small>TK-1038</small>
                                </span>
                            </div>
                        </td>
                        <td>
                            <div class="ticket-user-cell">
                                <span class="avatar">س</span>
                                سارا محمدی
                            </div>
                        </td>
                        <td>پیگیری سفارش</td>
                        <td><span class="priority-pill normal">عادی</span></td>
                        <td><span class="badge badge-success">پاسخ داده‌شده</span></td>
                        <td>دیروز</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.tickets.show', ['id' => 1]) }}" class="table-link">مشاهده</a>
                            </div>
                        </td>
                    </tr>

                    <tr data-status="open">
                        <td>
                            <div class="ticket-subject-cell">
                                <span class="ticket-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                    </svg>
                                </span>
                                <span class="ticket-meta">
                                    <strong>سوال درباره گارانتی هدفون</strong>
                                    <small>TK-1021</small>
                                </span>
                            </div>
                        </td>
                        <td>
                            <div class="ticket-user-cell">
                                <span class="avatar">م</span>
                                مریم احمدی
                            </div>
                        </td>
                        <td>گارانتی و خدمات</td>
                        <td><span class="priority-pill low">کم</span></td>
                        <td><span class="badge badge-warning">در انتظار پاسخ</span></td>
                        <td>۳ روز پیش</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.tickets.show', ['id' => 1]) }}" class="table-link">مشاهده</a>
                            </div>
                        </td>
                    </tr>

                    <tr data-status="answered">
                        <td>
                            <div class="ticket-subject-cell">
                                <span class="ticket-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                    </svg>
                                </span>
                                <span class="ticket-meta">
                                    <strong>درخواست فاکتور رسمی</strong>
                                    <small>TK-0995</small>
                                </span>
                            </div>
                        </td>
                        <td>
                            <div class="ticket-user-cell">
                                <span class="avatar">ر</span>
                                رضا کریمی
                            </div>
                        </td>
                        <td>پرداخت و فاکتور</td>
                        <td><span class="priority-pill normal">عادی</span></td>
                        <td><span class="badge badge-success">پاسخ داده‌شده</span></td>
                        <td>۱۴۰۵/۰۹/۱۰</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.tickets.show', ['id' => 1]) }}" class="table-link">مشاهده</a>
                            </div>
                        </td>
                    </tr>

                    <tr data-status="closed">
                        <td>
                            <div class="ticket-subject-cell">
                                <span class="ticket-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                    </svg>
                                </span>
                                <span class="ticket-meta">
                                    <strong>مشکل در پرداخت آنلاین</strong>
                                    <small>TK-0988</small>
                                </span>
                            </div>
                        </td>
                        <td>
                            <div class="ticket-user-cell">
                                <span class="avatar">ن</span>
                                نگار احمدی
                            </div>
                        </td>
                        <td>پرداخت و فاکتور</td>
                        <td><span class="priority-pill high">فوری</span></td>
                        <td><span class="badge badge-admin">بسته‌شده</span></td>
                        <td>۱۴۰۵/۰۹/۰۴</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.tickets.show', ['id' => 1]) }}" class="table-link">مشاهده</a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="empty-state" data-admin-tickets-empty hidden>
            <span class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="M20 20l-3.5-3.5"/>
                </svg>
            </span>
            <strong>تیکتی پیدا نشد</strong>
            <span>عبارت جستجو یا فیلتر را تغییر دهید.</span>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_tickets.js') }}" defer></script>
@endpush
