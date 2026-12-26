@extends('admin.layouts.panel')

@section('title', 'دسته‌بندی‌ها و برچسب‌های وبلاگ')
@section('page-title', 'دسته‌بندی‌های وبلاگ')
@section('page-subtitle', 'مدیریت دسته‌بندی‌ها و برچسب‌های مقالات')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_blog.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">دسته‌بندی‌ها و برچسب‌ها</h1>
            <p class="page-subtitle">ساخت و ویرایش دسته‌بندی‌های وبلاگ</p>
        </div>
        <div class="toolbar">
            <a href="{{ route('admin.blog.comments') }}" class="btn btn-outline">دیدگاه‌ها</a>
            <a href="{{ route('admin.blog.index') }}" class="btn btn-outline">همه نوشته‌ها</a>
        </div>
    </div>

    <div class="blog-two-col">
        <div>
            <section class="card">
                <header class="card-head">
                    <h2>دسته‌بندی‌های موجود</h2>
                    <span class="badge badge-admin">۴ دسته‌بندی</span>
                </header>

                <div class="category-row">
                    <span class="cat-name">
                        <strong>راهنمای خرید</strong>
                        <small>online-shopping-guide</small>
                    </span>
                    <span class="cat-count">۱۲ نوشته</span>
                    <a href="#" class="table-link">ویرایش</a>
                    <a href="#" class="table-link danger" data-toast="دسته‌بندی حذف شد (فقط ظاهر)">حذف</a>
                </div>

                <div class="category-row">
                    <span class="cat-name">
                        <strong>فناوری</strong>
                        <small>technology</small>
                    </span>
                    <span class="cat-count">۸ نوشته</span>
                    <a href="#" class="table-link">ویرایش</a>
                    <a href="#" class="table-link danger" data-toast="دسته‌بندی حذف شد (فقط ظاهر)">حذف</a>
                </div>

                <div class="category-row">
                    <span class="cat-name">
                        <strong>آموزش</strong>
                        <small>tutorials</small>
                    </span>
                    <span class="cat-count">۵ نوشته</span>
                    <a href="#" class="table-link">ویرایش</a>
                    <a href="#" class="table-link danger" data-toast="دسته‌بندی حذف شد (فقط ظاهر)">حذف</a>
                </div>

                <div class="category-row">
                    <span class="cat-name">
                        <strong>خانه و دکور</strong>
                        <small>home-decor</small>
                    </span>
                    <span class="cat-count">۳ نوشته</span>
                    <a href="#" class="table-link">ویرایش</a>
                    <a href="#" class="table-link danger" data-toast="دسته‌بندی حذف شد (فقط ظاهر)">حذف</a>
                </div>
            </section>

            <section class="card">
                <header class="card-head">
                    <h2>برچسب‌های پرکاربرد</h2>
                </header>
                <div class="tag-chips" style="padding: 18px 20px;">
                    <span class="tag-chip">خرید آنلاین</span>
                    <span class="tag-chip">راهنمای خرید</span>
                    <span class="tag-chip">فروشگاه</span>
                    <span class="tag-chip">هدفون</span>
                    <span class="tag-chip">ساعت هوشمند</span>
                    <span class="tag-chip">پاوربانک</span>
                    <span class="tag-chip">چیدمان</span>
                </div>
            </section>
        </div>

        <aside class="blog-form-side">
            <section class="card form-card">
                <header class="card-head">
                    <h2>دسته‌بندی جدید</h2>
                </header>
                <div class="form-grid">
                    <div class="form-group is-full">
                        <label class="form-label" for="cat-title">نام دسته‌بندی</label>
                        <input class="form-input" type="text" id="cat-title" placeholder="مثلاً: اخبار فروشگاه">
                    </div>
                    <div class="form-group is-full">
                        <label class="form-label" for="cat-slug">نامک</label>
                        <input class="form-input" type="text" id="cat-slug" placeholder="store-news" dir="ltr">
                    </div>
                    <div class="form-group is-full">
                        <label class="form-label" for="cat-desc">توضیح کوتاه</label>
                        <textarea class="form-textarea" id="cat-desc" placeholder="توضیح اختیاری درباره دسته‌بندی"></textarea>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-primary" data-toast="دسته‌بندی ذخیره شد (فقط ظاهر)">ذخیره دسته‌بندی</button>
                </div>
            </section>

            <section class="card form-card">
                <header class="card-head">
                    <h2>برچسب جدید</h2>
                </header>
                <div class="tag-input-row" style="padding: 18px 20px;">
                    <input class="form-input" type="text" placeholder="نام برچسب..." aria-label="نام برچسب">
                    <button type="button" class="btn btn-soft" data-toast="برچسب ذخیره شد (فقط ظاهر)">افزودن</button>
                </div>
            </section>
        </aside>
    </div>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_blog.js') }}" defer></script>
@endpush
