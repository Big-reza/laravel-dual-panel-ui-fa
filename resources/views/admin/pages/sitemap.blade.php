@extends('admin.layouts.panel')

@section('title', 'نقشه سایت')
@section('page-title', 'مدیریت نقشه سایت')
@section('page-subtitle', 'آدرس‌های sitemap.xml و کنترل خروج آدرس‌ها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_sitemap.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">نقشه سایت (Sitemap)</h1>
            <p class="page-subtitle">فهرست آدرس‌هایی که به موتورهای جستجو معرفی می‌شوند</p>
        </div>
        <div class="toolbar">
            <button type="button" class="btn btn-outline" data-toast="باز کردن sitemap.xml (فقط ظاهر)">باز کردن sitemap.xml</button>
            <button type="button" class="btn btn-soft" data-sitemap-clear>پاک کردن کش</button>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 20l-5 2V6l5-2 6 2 5-2v16l-5 2-6-2z"/><path d="M9 4v16M15 6v16"/></svg>
            </span>
            <span class="stat-meta">
                <small>تعداد کل آدرس‌ها</small>
                <strong>۸</strong>
            </span>
        </div>
        <div class="stat-card">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.3 7L12 12l8.7-5M12 22V12"/></svg>
            </span>
            <span class="stat-meta">
                <small>محصولات</small>
                <strong>۲</strong>
            </span>
        </div>
        <div class="stat-card">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
            </span>
            <span class="stat-meta">
                <small>دسته‌بندی‌ها</small>
                <strong>۲</strong>
            </span>
        </div>
        <div class="stat-card">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M6 6l12 12"/></svg>
            </span>
            <span class="stat-meta">
                <small>خارج‌شده از نقشه سایت</small>
                <strong data-sitemap-excluded-count>۱</strong>
            </span>
        </div>
    </div>

    {{-- Addresses table --}}
    <section class="card">
        <header class="card-head">
            <h2>آدرس‌های نقشه سایت</h2>
            <span class="badge badge-admin">آخرین تازه‌سازی: ۱۴۰۵/۱۰/۰۴ ۱۰:۳۰</span>
        </header>

        <div class="toolbar sitemap-toolbar">
            <input type="search" class="toolbar-search" placeholder="جستجوی آدرس یا عنوان..." aria-label="جستجوی نقشه سایت" data-sitemap-search>
            <select class="form-select sitemap-type" aria-label="نوع آدرس" data-sitemap-type>
                <option value="">همه انواع</option>
                <option value="static">ثابت</option>
                <option value="category">دسته‌بندی</option>
                <option value="product">محصول</option>
            </select>
        </div>

        <div class="table-wrap">
            <table class="table" id="sitemap-table">
                <thead>
                    <tr>
                        <th>نوع</th>
                        <th>عنوان و آدرس</th>
                        <th>وضعیت</th>
                        <th>در نقشه سایت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        // Sample sitemap rows for the appearance only
                        $rows = [
                            ['type' => 'static', 'label' => 'ثابت', 'badge' => 'badge-admin', 'title' => 'صفحه اصلی', 'url' => '/', 'excluded' => false],
                            ['type' => 'static', 'label' => 'ثابت', 'badge' => 'badge-admin', 'title' => 'فروشگاه', 'url' => '/shop', 'excluded' => false],
                            ['type' => 'static', 'label' => 'ثابت', 'badge' => 'badge-admin', 'title' => 'وبلاگ', 'url' => '/blog', 'excluded' => false],
                            ['type' => 'static', 'label' => 'ثابت', 'badge' => 'badge-admin', 'title' => 'تماس با ما', 'url' => '/contact', 'excluded' => false],
                            ['type' => 'category', 'label' => 'دسته‌بندی', 'badge' => 'badge-warning', 'title' => 'دیجیتال', 'url' => '/category/digital', 'excluded' => false],
                            ['type' => 'category', 'label' => 'دسته‌بندی', 'badge' => 'badge-warning', 'title' => 'پوشاک', 'url' => '/category/clothing', 'excluded' => false],
                            ['type' => 'product', 'label' => 'محصول', 'badge' => 'badge-success', 'title' => 'هدفون بی‌سیم', 'url' => '/product/wireless-headphones', 'excluded' => false],
                            ['type' => 'product', 'label' => 'محصول', 'badge' => 'badge-success', 'title' => 'کیف چرمی', 'url' => '/product/leather-bag', 'excluded' => true],
                        ];
                    @endphp

                    @foreach ($rows as $row)
                        <tr data-sitemap-row data-type="{{ $row['type'] }}">
                            <td><span class="badge {{ $row['badge'] }}">{{ $row['label'] }}</span></td>
                            <td data-label="عنوان و آدرس">
                                <span class="sitemap-title">{{ $row['title'] }}</span>
                                <span class="sitemap-url">{{ $row['url'] }}</span>
                            </td>
                            <td><span class="badge badge-success">فعال</span></td>
                            <td>
                                <span class="badge {{ $row['excluded'] ? 'badge-danger' : 'badge-success' }}" data-sitemap-state>
                                    {{ $row['excluded'] ? 'خارج شده' : 'وارد شده' }}
                                </span>
                            </td>
                            <td>
                                @if ($row['type'] !== 'static')
                                    <button type="button" class="table-link" data-sitemap-toggle
                                            data-title="{{ $row['title'] }}"
                                            data-excluded="{{ $row['excluded'] ? '1' : '0' }}">
                                        {{ $row['excluded'] ? 'برگرداندن' : 'خارج کردن' }}
                                    </button>
                                @else
                                    <span class="sitemap-dash">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="empty-state" data-sitemap-empty hidden>
            <span class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="M20 20l-3.5-3.5"/>
                </svg>
            </span>
            <strong>آدرسی پیدا نشد</strong>
            <span>عبارت جستجو یا نوع آدرس را تغییر دهید.</span>
        </div>

        <nav class="sitemap-pagination" aria-label="صفحه‌بندی نقشه سایت">
            <a href="#" class="is-disabled">قبلی</a>
            <a href="#" class="is-active">۱</a>
            <a href="#">بعدی</a>
        </nav>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_sitemap.js') }}" defer></script>
@endpush
