@extends('admin.layouts.panel')

@section('title', 'ویرایش محصول')
@section('page-title', 'ویرایش محصول')
@section('page-subtitle', 'تغییر اطلاعات محصول موجود')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_products.css') }}">
@endpush

@section('content')
    @php
        // Sample product data for the appearance only
        $product = [
            'name' => 'هدفون بی‌سیم',
            'sku' => 'SKU-1001',
            'category' => 'دیجیتال',
            'status' => 'فعال',
            'price' => '1250000',
            'sale_price' => '1100000',
            'stock' => '24',
            'weight' => '250',
            'slug' => 'wireless-headphones',
            'description' => "هدفون بی‌سیم با حذف نویز فعال، باتری ۳۰ ساعته و گارانتی ۱۸ ماهه.\nمناسب سفر، ورزش و تماس‌های کاری.",
        ];
    @endphp

    <div class="page-head">
        <div>
            <h1 class="page-title">ویرایش محصول: {{ $product['name'] }}</h1>
            <p class="page-subtitle">{{ $product['sku'] }} · آخرین ویرایش ۱۴۰۵/۱۰/۰۲</p>
        </div>
        <div class="toolbar">
            <button type="button" class="btn btn-soft" data-toast="مشاهده در سایت (فقط ظاهر)">مشاهده در سایت</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline">بازگشت به لیست</a>
        </div>
    </div>

    <section class="card form-card">
        <header class="card-head">
            <h2>اطلاعات محصول</h2>
            <span class="badge badge-admin">محل اتصال به بک‌اند</span>
        </header>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="product-name">نام محصول</label>
                <input type="text" class="form-input" id="product-name" value="{{ $product['name'] }}">
            </div>

            <div class="form-group">
                <label class="form-label" for="product-sku">کد محصول (SKU)</label>
                <input type="text" class="form-input" id="product-sku" value="{{ $product['sku'] }}" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label" for="product-category">دسته‌بندی</label>
                <select class="form-select" id="product-category">
                    @foreach (['دیجیتال', 'پوشاک', 'خانه و آشپزخانه', 'لوازم تحریر'] as $category)
                        <option @selected($category === $product['category'])>{{ $category }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="product-status">وضعیت</label>
                <select class="form-select" id="product-status">
                    @foreach (['فعال', 'ناموجود', 'پیش‌نویس'] as $status)
                        <option @selected($status === $product['status'])>{{ $status }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="product-price">قیمت (تومان)</label>
                <input type="text" class="form-input" id="product-price" value="{{ $product['price'] }}" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label" for="product-sale-price">قیمت با تخفیف (تومان)</label>
                <input type="text" class="form-input" id="product-sale-price" value="{{ $product['sale_price'] }}" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label" for="product-stock">موجودی انبار</label>
                <input type="number" class="form-input" id="product-stock" value="{{ $product['stock'] }}" min="0" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label" for="product-weight">وزن (گرم)</label>
                <input type="number" class="form-input" id="product-weight" value="{{ $product['weight'] }}" min="0" dir="ltr">
            </div>

            <div class="form-group is-full">
                <label class="form-label" for="product-description">توضیحات محصول</label>
                <textarea class="form-textarea" id="product-description">{{ $product['description'] }}</textarea>
            </div>
        </div>
    </section>

    <section class="card form-card">
        <header class="card-head">
            <h2>تصاویر محصول</h2>
            <span class="badge badge-admin">۲ تصویر</span>
        </header>
        <div class="form-grid">
            <div class="form-group is-full">
                <label class="form-label" for="product-images">افزودن تصویر</label>
                <input type="file" class="form-input" id="product-images" accept="image/*" multiple>
                <span class="form-hint">تصویر اصلی و گالری محصول را اینجا اضافه کنید.</span>
            </div>
            <div class="form-group is-full">
                <div class="product-gallery">
                    <span class="product-thumb">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                            <path d="M3.3 7L12 12l8.7-5M12 22V12"/>
                        </svg>
                    </span>
                    <span class="product-thumb">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <path d="M3 16l5-5 5 5 3-3 5 5"/>
                        </svg>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <section class="card form-card">
        <header class="card-head">
            <h2>سئو</h2>
        </header>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="product-slug">نامک (Slug)</label>
                <input type="text" class="form-input" id="product-slug" value="{{ $product['slug'] }}" dir="ltr">
            </div>
            <div class="form-group">
                <label class="form-label" for="product-seo-title">عنوان سئو</label>
                <input type="text" class="form-input" id="product-seo-title" placeholder="اختیاری">
            </div>
            <div class="form-group is-full">
                <label class="form-label" for="product-seo-description">توضیح متای صفحه</label>
                <textarea class="form-textarea" id="product-seo-description" placeholder="توضیح کوتاه برای موتورهای جستجو"></textarea>
            </div>
        </div>
    </section>

    <section class="card form-card">
        <div class="form-actions">
            <button type="button" class="btn btn-primary" data-toast="تغییرات محصول ذخیره شد (فقط ظاهر)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12l5 5L20 7"/>
                </svg>
                ذخیره تغییرات
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline">انصراف</a>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection
