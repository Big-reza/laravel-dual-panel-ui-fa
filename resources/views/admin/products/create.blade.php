@extends('admin.layouts.panel')

@section('title', 'افزودن محصول')
@section('page-title', 'افزودن محصول')
@section('page-subtitle', 'ثبت محصول جدید در فروشگاه')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">افزودن محصول</h1>
            <p class="page-subtitle">اطلاعات محصول جدید را وارد کنید</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M11 18l-6-6 6-6"/>
            </svg>
            بازگشت به لیست
        </a>
    </div>

    <section class="card form-card">
        <header class="card-head">
            <h2>اطلاعات محصول</h2>
            <span class="badge badge-admin">محل اتصال به بک‌اند</span>
        </header>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="product-name">نام محصول</label>
                <input type="text" class="form-input" id="product-name" placeholder="مثلاً هدفون بی‌سیم">
            </div>

            <div class="form-group">
                <label class="form-label" for="product-sku">کد محصول (SKU)</label>
                <input type="text" class="form-input" id="product-sku" placeholder="SKU-1001" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label" for="product-category">دسته‌بندی</label>
                <select class="form-select" id="product-category">
                    <option>دیجیتال</option>
                    <option>پوشاک</option>
                    <option>خانه و آشپزخانه</option>
                    <option>لوازم تحریر</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="product-status">وضعیت</label>
                <select class="form-select" id="product-status">
                    <option>فعال</option>
                    <option>ناموجود</option>
                    <option>پیش‌نویس</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="product-price">قیمت (تومان)</label>
                <input type="text" class="form-input" id="product-price" placeholder="۱٬۲۵۰٬۰۰۰">
            </div>

            <div class="form-group">
                <label class="form-label" for="product-sale-price">قیمت با تخفیف (تومان)</label>
                <input type="text" class="form-input" id="product-sale-price" placeholder="اختیاری">
            </div>

            <div class="form-group">
                <label class="form-label" for="product-stock">موجودی انبار</label>
                <input type="number" class="form-input" id="product-stock" placeholder="۲۴" min="0" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label" for="product-weight">وزن (گرم)</label>
                <input type="number" class="form-input" id="product-weight" placeholder="۲۵۰" min="0" dir="ltr">
            </div>

            <div class="form-group is-full">
                <label class="form-label" for="product-description">توضیحات محصول</label>
                <textarea class="form-textarea" id="product-description" placeholder="ویژگی‌ها و توضیح کوتاه محصول"></textarea>
            </div>
        </div>

        <div class="form-actions">
            <button type="button" class="btn btn-primary" data-toast="محصول ذخیره شد (فقط ظاهر)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12l5 5L20 7"/>
                </svg>
                ذخیره محصول
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline">انصراف</a>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection
