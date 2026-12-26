@extends('admin.layouts.panel')

@section('title', 'دسته‌بندی‌ها')
@section('page-title', 'دسته‌بندی محصولات')
@section('page-subtitle', 'مدیریت دسته‌بندی‌های فروشگاه')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_products.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">دسته‌بندی‌ها</h1>
            <p class="page-subtitle">دسته‌بندی‌های محصولات فروشگاه</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M11 18l-6-6 6-6"/>
            </svg>
            بازگشت به محصولات
        </a>
    </div>

    <div class="category-grid">
        <section class="card category-card">
            <span class="category-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="5" y="2" width="14" height="20" rx="2"/>
                    <path d="M11 18h2"/>
                </svg>
            </span>
            <strong>دیجیتال</strong>
            <small>۲ محصول</small>
            <span class="badge badge-success">فعال</span>
        </section>

        <section class="card category-card">
            <span class="category-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"/>
                    <path d="M3 6h18"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
            </span>
            <strong>پوشاک</strong>
            <small>۱ محصول</small>
            <span class="badge badge-success">فعال</span>
        </section>

        <section class="card category-card">
            <span class="category-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 10.5L12 3l9 7.5"/>
                    <path d="M5 9.5V21h14V9.5"/>
                    <path d="M9 21v-6h6v6"/>
                </svg>
            </span>
            <strong>خانه و آشپزخانه</strong>
            <small>۱ محصول</small>
            <span class="badge badge-success">فعال</span>
        </section>

        <section class="card category-card">
            <span class="category-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6z"/>
                    <path d="M14 2v6h6"/>
                    <path d="M8 13h8M8 17h5"/>
                </svg>
            </span>
            <strong>لوازم تحریر</strong>
            <small>۱ محصول</small>
            <span class="badge badge-success">فعال</span>
        </section>
    </div>

    <section class="card">
        <header class="card-head">
            <h2>افزودن دسته‌بندی</h2>
            <span class="badge badge-admin">آماده اتصال به بک‌اند</span>
        </header>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="category-name">نام دسته‌بندی</label>
                <input type="text" class="form-input" id="category-name" placeholder="مثلاً ورزشی">
            </div>
            <div class="form-group">
                <label class="form-label" for="category-slug">نامک (Slug)</label>
                <input type="text" class="form-input" id="category-slug" placeholder="sport" dir="ltr">
            </div>
        </div>
        <div class="form-actions">
            <button type="button" class="btn btn-primary" data-toast="دسته‌بندی اضافه شد (فقط ظاهر)">افزودن دسته‌بندی</button>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection
