@extends('admin.layouts.panel')

@section('title', 'وبلاگ')
@section('page-title', 'مدیریت وبلاگ')
@section('page-subtitle', 'نوشته‌ها، دسته‌بندی‌ها و دیدگاه‌ها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_blog.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">نوشته‌های وبلاگ</h1>
            <p class="page-subtitle">لیست همه مقالات منتشرشده و پیش‌نویس‌ها</p>
        </div>
        <div class="toolbar">
            <a href="{{ route('admin.blog.categories') }}" class="btn btn-outline">دسته‌بندی‌ها و برچسب‌ها</a>
            <a href="{{ route('admin.blog.comments') }}" class="btn btn-soft">دیدگاه‌ها</a>
            <a href="{{ route('admin.blog.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                نوشته جدید
            </a>
        </div>
    </div>

    <section class="card">
        <header class="card-head">
            <h2>همه نوشته‌ها</h2>
            <div class="toolbar">
                <input type="search" class="toolbar-search" placeholder="جستجوی عنوان یا نویسنده..." aria-label="جستجوی نوشته" data-blog-search>
            </div>
        </header>

        <div class="toolbar blog-filters">
            <div class="filter-tabs" data-blog-tabs>
                <button type="button" class="filter-tab is-active" data-filter="all">همه</button>
                <button type="button" class="filter-tab" data-filter="published">منتشرشده</button>
                <button type="button" class="filter-tab" data-filter="draft">پیش‌نویس</button>
            </div>
            <span class="badge badge-admin">۵ نوشته</span>
        </div>

        <div class="table-wrap">
            <table class="table" id="blog-posts-table">
                <thead>
                    <tr>
                        <th>نوشته</th>
                        <th>دسته‌بندی</th>
                        <th>نویسنده</th>
                        <th>وضعیت</th>
                        <th>بازدید</th>
                        <th>تاریخ انتشار</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr data-status="published">
                        <td>
                            <div class="post-title-cell">
                                <span class="post-thumb">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 5h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z"/>
                                        <path d="M8 10h8M8 14h5"/>
                                    </svg>
                                </span>
                                <span class="post-meta">
                                    <strong>راهنمای کامل خرید آنلاین</strong>
                                    <small>راهنمای-کامل-خرید-آنلاین</small>
                                </span>
                            </div>
                        </td>
                        <td>راهنمای خرید</td>
                        <td>سارا محمدی</td>
                        <td><span class="badge badge-success">منتشرشده</span></td>
                        <td>۱٬۲۴۰</td>
                        <td>۱۴۰۵/۱۰/۰۱</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.blog.edit', ['slug' => 'online-shopping-guide']) }}" class="table-link">ویرایش</a>
                                <a href="#" class="table-link" data-toast="پیش‌نمایش مقاله فقط ظاهر است">مشاهده</a>
                            </div>
                        </td>
                    </tr>

                    <tr data-status="published">
                        <td>
                            <div class="post-title-cell">
                                <span class="post-thumb">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 5h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z"/>
                                        <path d="M8 10h8M8 14h5"/>
                                    </svg>
                                </span>
                                <span class="post-meta">
                                    <strong>چطور هدفون مناسب سفر انتخاب کنیم؟</strong>
                                    <small>انتخاب-هدفون-سفر</small>
                                </span>
                            </div>
                        </td>
                        <td>راهنمای خرید</td>
                        <td>سارا محمدی</td>
                        <td><span class="badge badge-success">منتشرشده</span></td>
                        <td>۸۶۰</td>
                        <td>۱۴۰۵/۰۹/۲۸</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.blog.edit', ['slug' => 'travel-headphones']) }}" class="table-link">ویرایش</a>
                                <a href="#" class="table-link" data-toast="پیش‌نمایش مقاله فقط ظاهر است">مشاهده</a>
                            </div>
                        </td>
                    </tr>

                    <tr data-status="published">
                        <td>
                            <div class="post-title-cell">
                                <span class="post-thumb">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 5h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z"/>
                                        <path d="M8 10h8M8 14h5"/>
                                    </svg>
                                </span>
                                <span class="post-meta">
                                    <strong>۵ ویژگی مهم ساعت هوشمند</strong>
                                    <small>ویژگی-ساعت-هوشمند</small>
                                </span>
                            </div>
                        </td>
                        <td>فناوری</td>
                        <td>علی رضایی</td>
                        <td><span class="badge badge-success">منتشرشده</span></td>
                        <td>۶۳۵</td>
                        <td>۱۴۰۵/۰۹/۲۰</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.blog.edit', ['slug' => 'smartwatch-features']) }}" class="table-link">ویرایش</a>
                                <a href="#" class="table-link" data-toast="پیش‌نمایش مقاله فقط ظاهر است">مشاهده</a>
                            </div>
                        </td>
                    </tr>

                    <tr data-status="draft">
                        <td>
                            <div class="post-title-cell">
                                <span class="post-thumb">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 5h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z"/>
                                        <path d="M8 10h8M8 14h5"/>
                                    </svg>
                                </span>
                                <span class="post-meta">
                                    <strong>راهنمای نگهداری از پاوربانک</strong>
                                    <small>نگهداری-پاوربانک</small>
                                </span>
                            </div>
                        </td>
                        <td>آموزش</td>
                        <td>سارا محمدی</td>
                        <td><span class="badge badge-warning">پیش‌نویس</span></td>
                        <td>—</td>
                        <td>—</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.blog.edit', ['slug' => 'powerbank-care']) }}" class="table-link">ویرایش</a>
                                <a href="#" class="table-link" data-toast="پیش‌نمایش فقط ظاهر است">پیش‌نمایش</a>
                            </div>
                        </td>
                    </tr>

                    <tr data-status="draft">
                        <td>
                            <div class="post-title-cell">
                                <span class="post-thumb">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 5h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z"/>
                                        <path d="M8 10h8M8 14h5"/>
                                    </svg>
                                </span>
                                <span class="post-meta">
                                    <strong>چیدمان میز کار با لوازم جانبی</strong>
                                    <small>چیدمان-میز-کار</small>
                                </span>
                            </div>
                        </td>
                        <td>خانه و دکور</td>
                        <td>نگار احمدی</td>
                        <td><span class="badge badge-warning">پیش‌نویس</span></td>
                        <td>—</td>
                        <td>—</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.blog.edit', ['slug' => 'desk-setup']) }}" class="table-link">ویرایش</a>
                                <a href="#" class="table-link" data-toast="پیش‌نمایش فقط ظاهر است">پیش‌نمایش</a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="empty-state" data-blog-empty hidden>
            <span class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="M20 20l-3.5-3.5"/>
                </svg>
            </span>
            <strong>نوشته‌ای پیدا نشد</strong>
            <span>عبارت جستجو یا فیلتر را تغییر دهید.</span>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_blog.js') }}" defer></script>
@endpush
