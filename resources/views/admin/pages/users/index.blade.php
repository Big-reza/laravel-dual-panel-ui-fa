@extends('admin.layouts.panel')

@section('title', 'کاربران')
@section('page-title', 'مدیریت کاربران')
@section('page-subtitle', 'لیست کاربران فروشگاه')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_users.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">کاربران</h1>
            <p class="page-subtitle">لیست کاربران ثبت‌نام‌شده در فروشگاه</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            افزودن کاربر
        </a>
    </div>

    <section class="card">
        <header class="card-head">
            <h2>همه کاربران</h2>
            <div class="toolbar">
                <input type="search" class="toolbar-search" placeholder="جستجوی نام یا ایمیل..." aria-label="جستجوی کاربر" data-table-search="users-table">
            </div>
        </header>

        <div class="toolbar users-filters">
            <div class="filter-tabs" data-table-tabs="users-table">
                <button type="button" class="filter-tab is-active" data-filter="all">همه</button>
                <button type="button" class="filter-tab" data-filter="active">فعال</button>
                <button type="button" class="filter-tab" data-filter="blocked">مسدود</button>
            </div>
            <span class="badge badge-admin">۵ کاربر</span>
        </div>

        <div class="table-wrap">
            <table class="table" id="users-table">
                <thead>
                    <tr>
                        <th>کاربر</th>
                        <th>ایمیل</th>
                        <th>نقش</th>
                        <th>وضعیت</th>
                        <th>تاریخ عضویت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr data-status="active">
                        <td>
                            <div class="user-cell">
                                <span class="avatar">م</span>
                                <span class="user-info">
                                    <strong>مدیر سیستم</strong>
                                    <small>admin</small>
                                </span>
                            </div>
                        </td>
                        <td>admin@shop.test</td>
                        <td><span class="badge badge-admin">مدیر کل</span></td>
                        <td><span class="badge badge-success">فعال</span></td>
                        <td>۱۴۰۵/۰۹/۰۱</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.users.create') }}" class="table-link">ویرایش</a>
                                <a href="#" class="table-link danger" data-toast="این بخش فقط ظاهر است">مسدود کردن</a>
                            </div>
                        </td>
                    </tr>
                    <tr data-status="active">
                        <td>
                            <div class="user-cell">
                                <span class="avatar">س</span>
                                <span class="user-info">
                                    <strong>سارا محمدی</strong>
                                    <small>sara</small>
                                </span>
                            </div>
                        </td>
                        <td>sara@shop.test</td>
                        <td><span class="badge badge-admin">مدیر فروش</span></td>
                        <td><span class="badge badge-success">فعال</span></td>
                        <td>۱۴۰۵/۰۹/۱۰</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.users.create') }}" class="table-link">ویرایش</a>
                                <a href="#" class="table-link danger" data-toast="این بخش فقط ظاهر است">مسدود کردن</a>
                            </div>
                        </td>
                    </tr>
                    <tr data-status="active">
                        <td>
                            <div class="user-cell">
                                <span class="avatar">ع</span>
                                <span class="user-info">
                                    <strong>علی رضایی</strong>
                                    <small>ali</small>
                                </span>
                            </div>
                        </td>
                        <td>ali@shop.test</td>
                        <td><span class="badge badge-admin">پشتیبانی</span></td>
                        <td><span class="badge badge-success">فعال</span></td>
                        <td>۱۴۰۵/۰۹/۱۴</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.users.create') }}" class="table-link">ویرایش</a>
                                <a href="#" class="table-link danger" data-toast="این بخش فقط ظاهر است">مسدود کردن</a>
                            </div>
                        </td>
                    </tr>
                    <tr data-status="blocked">
                        <td>
                            <div class="user-cell">
                                <span class="avatar">م</span>
                                <span class="user-info">
                                    <strong>مریم احمدی</strong>
                                    <small>maryam</small>
                                </span>
                            </div>
                        </td>
                        <td>maryam@shop.test</td>
                        <td><span class="badge badge-admin">کاربر</span></td>
                        <td><span class="badge badge-danger">مسدود</span></td>
                        <td>۱۴۰۵/۰۹/۱۸</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.users.create') }}" class="table-link">ویرایش</a>
                                <a href="#" class="table-link" data-toast="این بخش فقط ظاهر است">فعال کردن</a>
                            </div>
                        </td>
                    </tr>
                    <tr data-status="active">
                        <td>
                            <div class="user-cell">
                                <span class="avatar">ر</span>
                                <span class="user-info">
                                    <strong>رضا کریمی</strong>
                                    <small>reza</small>
                                </span>
                            </div>
                        </td>
                        <td>reza@shop.test</td>
                        <td><span class="badge badge-admin">انباردار</span></td>
                        <td><span class="badge badge-success">فعال</span></td>
                        <td>۱۴۰۵/۰۹/۲۰</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.users.create') }}" class="table-link">ویرایش</a>
                                <a href="#" class="table-link danger" data-toast="این بخش فقط ظاهر است">مسدود کردن</a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="empty-state" data-table-empty="users-table" hidden>
            <span class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="M20 20l-3.5-3.5"/>
                </svg>
            </span>
            <strong>کاربری پیدا نشد</strong>
            <span>عبارت جستجو یا فیلتر را تغییر دهید.</span>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_users.js') }}" defer></script>
@endpush
