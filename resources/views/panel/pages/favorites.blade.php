@extends('panel.layouts.panel')

@section('title', 'علاقه‌مندی‌ها')
@section('page-title', 'علاقه‌مندی‌ها')
@section('page-subtitle', 'محصولات ذخیره‌شده شما')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_favorites.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">علاقه‌مندی‌ها</h1>
            <p class="page-subtitle">محصولاتی که برای خرید بعدی ذخیره کرده‌اید</p>
        </div>
        <span class="badge badge-users">۴ محصول</span>
    </div>

    <div class="favorites-grid" data-favorites-grid>
        <article class="card favorite-card">
            <span class="favorite-thumb">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="5" y="2" width="14" height="20" rx="2"/>
                    <path d="M11 18h2"/>
                </svg>
            </span>
            <div class="favorite-info">
                <strong>هدفون بی‌سیم</strong>
                <small>دیجیتال</small>
                <span class="favorite-price">۱٬۲۵۰٬۰۰۰ تومان</span>
            </div>
            <div class="favorite-actions">
                <button type="button" class="btn btn-primary" data-toast="به سبد خرید اضافه شد (فقط ظاهر)">افزودن به سبد</button>
                <button type="button" class="btn btn-outline" data-favorite-remove data-toast="از علاقه‌مندی‌ها حذف شد">حذف</button>
            </div>
        </article>

        <article class="card favorite-card">
            <span class="favorite-thumb">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v5l3 2"/>
                </svg>
            </span>
            <div class="favorite-info">
                <strong>ساعت هوشمند</strong>
                <small>دیجیتال</small>
                <span class="favorite-price">۲٬۴۰۰٬۰۰۰ تومان</span>
            </div>
            <div class="favorite-actions">
                <button type="button" class="btn btn-primary" data-toast="به سبد خرید اضافه شد (فقط ظاهر)">افزودن به سبد</button>
                <button type="button" class="btn btn-outline" data-favorite-remove data-toast="از علاقه‌مندی‌ها حذف شد">حذف</button>
            </div>
        </article>

        <article class="card favorite-card">
            <span class="favorite-thumb">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"/>
                    <path d="M3 6h18"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
            </span>
            <div class="favorite-info">
                <strong>کیف چرمی</strong>
                <small>پوشاک</small>
                <span class="favorite-price">۸۹۰٬۰۰۰ تومان</span>
            </div>
            <div class="favorite-actions">
                <button type="button" class="btn btn-primary" data-toast="به سبد خرید اضافه شد (فقط ظاهر)">افزودن به سبد</button>
                <button type="button" class="btn btn-outline" data-favorite-remove data-toast="از علاقه‌مندی‌ها حذف شد">حذف</button>
            </div>
        </article>

        <article class="card favorite-card">
            <span class="favorite-thumb">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                    <path d="M3.3 7L12 12l8.7-5"/>
                    <path d="M12 22V12"/>
                </svg>
            </span>
            <div class="favorite-info">
                <strong>فنجان سرامیکی</strong>
                <small>خانه و آشپزخانه</small>
                <span class="favorite-price">۱۹۵٬۰۰۰ تومان</span>
            </div>
            <div class="favorite-actions">
                <button type="button" class="btn btn-primary" data-toast="به سبد خرید اضافه شد (فقط ظاهر)">افزودن به سبد</button>
                <button type="button" class="btn btn-outline" data-favorite-remove data-toast="از علاقه‌مندی‌ها حذف شد">حذف</button>
            </div>
        </article>
    </div>

    <div class="card">
        <div class="empty-state" data-favorites-empty hidden>
            <span class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21.2l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.8z"/>
                </svg>
            </span>
            <strong>لیست علاقه‌مندی‌ها خالی است</strong>
            <span>محصولات مورد علاقه خود را از فروشگاه اضافه کنید.</span>
            <a href="{{ route('home') }}" class="btn btn-soft">رفتن به فروشگاه</a>
        </div>
    </div>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/user_favorites.js') }}" defer></script>
@endpush
