{{-- Shared post form fields for create and edit pages.
     Pass $isEdit = true when editing an existing post. --}}
@php $isEdit = $isEdit ?? false; @endphp

<div class="blog-form-grid">
    <div class="blog-form-main">
        <section class="card form-card">
            <header class="card-head">
                <h2>محتوای نوشته</h2>
                <span class="badge badge-admin">ظاهر آماده</span>
            </header>

            <div class="form-grid">
                <div class="form-group is-full">
                    <label class="form-label" for="post-title">عنوان نوشته</label>
                    <input class="form-input" type="text" id="post-title" placeholder="مثلاً: راهنمای کامل خرید آنلاین" value="{{ $isEdit ? 'راهنمای کامل خرید آنلاین' : '' }}">
                </div>

                <div class="form-group">
                    <label class="form-label" for="post-slug">نامک (Slug)</label>
                    <input class="form-input" type="text" id="post-slug" placeholder="online-shopping-guide" dir="ltr" value="{{ $isEdit ? 'online-shopping-guide' : '' }}">
                    <span class="form-hint">در آدرس صفحه استفاده می‌شود؛ فقط حروف انگلیسی و خط تیره.</span>
                </div>

                <div class="form-group">
                    <label class="form-label" for="post-category">دسته‌بندی</label>
                    <select class="form-select" id="post-category">
                        <option>راهنمای خرید</option>
                        <option>فناوری</option>
                        <option>آموزش</option>
                        <option>خانه و دکور</option>
                    </select>
                </div>

                <div class="form-group is-full">
                    <label class="form-label" for="post-excerpt">خلاصه نوشته</label>
                    <textarea class="form-textarea" id="post-excerpt" placeholder="خلاصه کوتاه برای کارت مقاله و متا..." data-char-input>{{ $isEdit ? 'در این مقاله یاد می‌گیرید چطور محصول مناسب را انتخاب کنید، از تخفیف‌ها باخبر شوید و سفارش خود را سالم تحویل بگیرید.' : '' }}</textarea>
                    <span class="char-count" data-char-count>۰ / ۱۶۰</span>
                </div>

                <div class="form-group is-full">
                    <label class="form-label" for="post-content">متن نوشته</label>
                    <textarea class="form-textarea" id="post-content" style="min-height: 240px;" placeholder="متن کامل مقاله را اینجا بنویسید..."></textarea>
                    <span class="form-hint">محل نمایش ویرایشگر متن؛ در نسخه نهایی می‌توانید ویرایشگر پیشرفته وصل کنید.</span>
                </div>
            </div>
        </section>
    </div>

    <aside class="blog-form-side">
        <section class="card form-card">
            <header class="card-head">
                <h2>انتشار</h2>
            </header>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="post-status">وضعیت</label>
                    <select class="form-select" id="post-status">
                        <option {{ $isEdit ? 'selected' : '' }}>منتشرشده</option>
                        <option {{ $isEdit ? '' : 'selected' }}>پیش‌نویس</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="post-date">تاریخ انتشار</label>
                    <input class="form-input" type="text" id="post-date" placeholder="۱۴۰۵/۱۰/۰۵" value="{{ $isEdit ? '۱۴۰۵/۱۰/۰۱' : '' }}">
                </div>

                <div class="form-group">
                    <label class="form-label" for="post-author">نویسنده</label>
                    <select class="form-select" id="post-author">
                        <option>سارا محمدی</option>
                        <option>علی رضایی</option>
                        <option>نگار احمدی</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="post-featured">نوشته ویژه</label>
                    <select class="form-select" id="post-featured">
                        <option>خیر</option>
                        <option>بله</option>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-primary" data-toast="{{ $isEdit ? 'تغییرات ذخیره شد (فقط ظاهر)' : 'نوشته ذخیره شد (فقط ظاهر)' }}">
                    {{ $isEdit ? 'ذخیره تغییرات' : 'ذخیره نوشته' }}
                </button>
                <a href="{{ route('admin.blog.index') }}" class="btn btn-outline">انصراف</a>
            </div>
        </section>

        <section class="card form-card">
            <header class="card-head">
                <h2>تصویر کاور</h2>
            </header>
            <div class="form-grid">
                <div class="form-group is-full">
                    <label class="form-label">رنگ پس‌زمینه کاور</label>
                    <div class="tone-picker" data-tone-picker>
                        <button type="button" class="tone-1 is-active" aria-label="آبی بنفش"></button>
                        <button type="button" class="tone-2" aria-label="آبی روشن"></button>
                        <button type="button" class="tone-3" aria-label="سبز"></button>
                        <button type="button" class="tone-4" aria-label="نارنجی"></button>
                        <button type="button" class="tone-5" aria-label="صورتی"></button>
                    </div>
                    <span class="form-hint">فعلاً تصویر واقعی آپلود نمی‌شود؛ رنگ کاور به‌صورت ظاهری انتخاب می‌شود.</span>
                </div>
            </div>
        </section>

        <section class="card form-card">
            <header class="card-head">
                <h2>برچسب‌ها</h2>
            </header>
            <div class="tag-input-row">
                <input class="form-input" type="text" placeholder="برچسب جدید..." aria-label="برچسب جدید">
                <button type="button" class="btn btn-soft" data-toast="برچسب اضافه شد (فقط ظاهر)">افزودن</button>
            </div>
            <div class="tag-chips">
                <span class="tag-chip">
                    راهنمای خرید
                    <button type="button" aria-label="حذف برچسب">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                </span>
                <span class="tag-chip">
                    خرید آنلاین
                    <button type="button" aria-label="حذف برچسب">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                </span>
                <span class="tag-chip">
                    فروشگاه
                    <button type="button" aria-label="حذف برچسب">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                </span>
            </div>
        </section>
    </aside>
</div>
