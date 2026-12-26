@extends('admin.layouts.panel')

@section('title', 'محصولات')
@section('page-title', 'مدیریت محصولات')
@section('page-subtitle', 'لیست محصولات فروشگاه')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_products.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">محصولات</h1>
            <p class="page-subtitle">لیست محصولات ثبت‌شده در فروشگاه</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            افزودن محصول
        </a>
    </div>

    <section class="card">
        <header class="card-head">
            <h2>همه محصولات</h2>
            <div class="toolbar">
                <input type="search" class="toolbar-search" placeholder="جستجوی نام یا کد محصول..." aria-label="جستجوی محصول" data-table-search="products-table">
            </div>
        </header>

        <div class="toolbar products-filters">
            <div class="filter-tabs" data-table-tabs="products-table">
                <button type="button" class="filter-tab is-active" data-filter="all">همه</button>
                <button type="button" class="filter-tab" data-filter="active">فعال</button>
                <button type="button" class="filter-tab" data-filter="out">ناموجود</button>
            </div>
            <span class="badge badge-admin">۵ محصول</span>
        </div>

        <div class="table-wrap">
            <table class="table" id="products-table">
                <thead>
                    <tr>
                        <th>محصول</th>
                        <th>دسته‌بندی</th>
                        <th>قیمت</th>
                        <th>موجودی</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr data-status="active">
                        <td>
                            <div class="product-cell">
                                <span class="product-thumb">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                                        <path d="M3.3 7L12 12l8.7-5"/>
                                        <path d="M12 22V12"/>
                                    </svg>
                                </span>
                                <span class="product-info">
                                    <strong>هدفون بی‌سیم</strong>
                                    <small>SKU-1001</small>
                                </span>
                            </div>
                        </td>
                        <td>دیجیتال</td>
                        <td>۱٬۲۵۰٬۰۰۰ تومان</td>
                        <td>۲۴</td>
                        <td><span class="badge badge-success">فعال</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.products.edit', ['id' => 1]) }}" class="table-link">ویرایش</a>
                                <a href="#" class="table-link danger" data-toast="این بخش فقط ظاهر است">حذف</a>
                            </div>
                        </td>
                    </tr>
                    <tr data-status="active">
                        <td>
                            <div class="product-cell">
                                <span class="product-thumb">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                                        <path d="M3.3 7L12 12l8.7-5"/>
                                        <path d="M12 22V12"/>
                                    </svg>
                                </span>
                                <span class="product-info">
                                    <strong>ساعت هوشمند</strong>
                                    <small>SKU-1002</small>
                                </span>
                            </div>
                        </td>
                        <td>دیجیتال</td>
                        <td>۲٬۴۰۰٬۰۰۰ تومان</td>
                        <td>۱۰</td>
                        <td><span class="badge badge-success">فعال</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.products.edit', ['id' => 1]) }}" class="table-link">ویرایش</a>
                                <a href="#" class="table-link danger" data-toast="این بخش فقط ظاهر است">حذف</a>
                            </div>
                        </td>
                    </tr>
                    <tr data-status="out">
                        <td>
                            <div class="product-cell">
                                <span class="product-thumb">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"/>
                                        <path d="M3 6h18"/>
                                        <path d="M16 10a4 4 0 0 1-8 0"/>
                                    </svg>
                                </span>
                                <span class="product-info">
                                    <strong>کیف چرمی</strong>
                                    <small>SKU-1003</small>
                                </span>
                            </div>
                        </td>
                        <td>پوشاک</td>
                        <td>۸۹۰٬۰۰۰ تومان</td>
                        <td>۰</td>
                        <td><span class="badge badge-danger">ناموجود</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.products.edit', ['id' => 1]) }}" class="table-link">ویرایش</a>
                                <a href="#" class="table-link danger" data-toast="این بخش فقط ظاهر است">حذف</a>
                            </div>
                        </td>
                    </tr>
                    <tr data-status="active">
                        <td>
                            <div class="product-cell">
                                <span class="product-thumb">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                                        <path d="M3.3 7L12 12l8.7-5"/>
                                        <path d="M12 22V12"/>
                                    </svg>
                                </span>
                                <span class="product-info">
                                    <strong>فنجان سرامیکی</strong>
                                    <small>SKU-1004</small>
                                </span>
                            </div>
                        </td>
                        <td>خانه و آشپزخانه</td>
                        <td>۱۹۵٬۰۰۰ تومان</td>
                        <td>۶۸</td>
                        <td><span class="badge badge-success">فعال</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.products.edit', ['id' => 1]) }}" class="table-link">ویرایش</a>
                                <a href="#" class="table-link danger" data-toast="این بخش فقط ظاهر است">حذف</a>
                            </div>
                        </td>
                    </tr>
                    <tr data-status="out">
                        <td>
                            <div class="product-cell">
                                <span class="product-thumb">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"/>
                                        <path d="M3 6h18"/>
                                        <path d="M16 10a4 4 0 0 1-8 0"/>
                                    </svg>
                                </span>
                                <span class="product-info">
                                    <strong>دفتر یادداشت</strong>
                                    <small>SKU-1005</small>
                                </span>
                            </div>
                        </td>
                        <td>لوازم تحریر</td>
                        <td>۷۵٬۰۰۰ تومان</td>
                        <td>۰</td>
                        <td><span class="badge badge-danger">ناموجود</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.products.edit', ['id' => 1]) }}" class="table-link">ویرایش</a>
                                <a href="#" class="table-link danger" data-toast="این بخش فقط ظاهر است">حذف</a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="empty-state" data-table-empty="products-table" hidden>
            <span class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="M20 20l-3.5-3.5"/>
                </svg>
            </span>
            <strong>محصولی پیدا نشد</strong>
            <span>عبارت جستجو یا فیلتر را تغییر دهید.</span>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_products.js') }}" defer></script>
@endpush
