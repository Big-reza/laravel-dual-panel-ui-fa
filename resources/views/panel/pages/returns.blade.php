@extends('panel.layouts.panel')

@section('title', 'مرجوعی و گارانتی')
@section('page-title', 'مرجوعی و گارانتی')
@section('page-subtitle', 'درخواست بازگشت کالا و پیگیری وضعیت آن')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_returns.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">مرجوعی و گارانتی</h1>
            <p class="page-subtitle">کالای معیوب یا ناسازگار را تا ۷ روز بعد از تحویل بازگردانید</p>
        </div>
        <span class="badge badge-users">۲ درخواست</span>
    </div>

    {{-- How it works --}}
    <div class="return-guide">
        <div class="return-step">
            <span class="return-step-num">۱</span>
            <strong>ثبت درخواست</strong>
            <small>سفارش و کالا را انتخاب کنید و دلیل بازگشت را بنویسید.</small>
        </div>
        <div class="return-step">
            <span class="return-step-num">۲</span>
            <strong>بررسی کارشناس</strong>
            <small>درخواست شما حداکثر تا ۲ روز کاری بررسی می‌شود.</small>
        </div>
        <div class="return-step">
            <span class="return-step-num">۳</span>
            <strong>بازگشت وجه یا تعویض</strong>
            <small>مبلغ به کیف پول برمی‌گردد یا کالای تازه ارسال می‌شود.</small>
        </div>
    </div>

    {{-- New request form --}}
    <details class="card form-card return-form" data-return-form>
        <summary class="return-form-head">
            <span>
                <strong>ثبت درخواست مرجوعی جدید</strong>
                <small>فرم زیر را کامل کنید</small>
            </span>
            <span class="return-plus">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            </span>
        </summary>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="return-order">سفارش</label>
                <select class="form-select" id="return-order">
                    <option>سفارش #۱۰۲۲ — لامپ رومیزی مطالعه هوشمند</option>
                    <option>سفارش #۱۰۲۰ — مبدل هدفون به USB-C</option>
                    <option>سفارش #۱۰۲۴ — کیبورد مکانیکال گیمینگ</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="return-product">کالا</label>
                <select class="form-select" id="return-product">
                    <option>لامپ رومیزی مطالعه هوشمند</option>
                    <option>کیف چرم دست‌دوز</option>
                    <option>مبدل هدفون به USB-C</option>
                </select>
            </div>
            <div class="form-group is-full">
                <label class="form-label" for="return-reason">دلیل بازگشت</label>
                <select class="form-select" id="return-reason">
                    <option>کالا سالم نیست</option>
                    <option>با توضیحات فرق دارد</option>
                    <option>ارسال اشتباه</option>
                    <option>انصراف از خرید</option>
                </select>
            </div>
            <div class="form-group is-full">
                <label class="form-label" for="return-note">توضیحات</label>
                <textarea class="form-textarea" id="return-note" maxlength="500" placeholder="مشکل کالا را کوتاه توضیح دهید..." data-return-note></textarea>
                <span class="form-hint"><span data-return-count>۰</span> از ۵۰۰ کاراکتر</span>
            </div>
            <div class="form-group is-full">
                <label class="form-label" for="return-file">تصویر کالا (اختیاری)</label>
                <input type="file" class="form-input" id="return-file" accept="image/*" multiple>
                <span class="form-hint">حداکثر ۳ تصویر، هر تصویر تا ۵ مگابایت.</span>
            </div>
        </div>
        <div class="form-actions">
            <button type="button" class="btn btn-primary" data-return-submit>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>
                ثبت درخواست
            </button>
            <button type="button" class="btn btn-outline" data-return-cancel>انصراف</button>
        </div>
    </details>

    {{-- Return requests --}}
    <div class="return-list">
        <article class="card return-card">
            <div class="return-main">
                <span class="return-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14L4 9l5-5"/><path d="M4 9h11a5 5 0 0 1 5 5v6"/></svg>
                </span>
                <div class="return-info">
                    <strong>درخواست RT-204 · سفارش #۱۰۲۲</strong>
                    <small>۱۴۰۵/۰۹/۲۵ · لامپ رومیزی مطالعه هوشمند</small>
                    <p>دلیل: کالا سالم نیست — بدنه کالا هنگام تحویل خط داشت.</p>
                </div>
                <span class="badge badge-warning">در حال بررسی</span>
            </div>
            <div class="return-actions">
                <button type="button" class="btn btn-outline btn-sm" data-toast="پیگیری درخواست (فقط ظاهر)">پیگیری درخواست</button>
                <button type="button" class="btn btn-soft btn-sm" data-toast="ویرایش درخواست (فقط ظاهر)">ویرایش</button>
            </div>
        </article>

        <article class="card return-card">
            <div class="return-main">
                <span class="return-icon success">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>
                </span>
                <div class="return-info">
                    <strong>درخواست RT-198 · سفارش #۱۰۲۰</strong>
                    <small>۱۴۰۵/۰۹/۰۸ · مبدل هدفون به USB-C</small>
                    <p>مبلغ ۳۰۰٬۰۰۰ تومان به کیف پول شما برگشت.</p>
                </div>
                <span class="badge badge-success">تایید شده</span>
            </div>
            <div class="return-actions">
                <a href="{{ route('panel.wallet') }}" class="btn btn-outline btn-sm">مشاهده کیف پول</a>
            </div>
        </article>
    </div>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/user_returns.js') }}" defer></script>
@endpush
