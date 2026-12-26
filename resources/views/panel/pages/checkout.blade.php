@extends('panel.layouts.panel')

@section('title', 'تکمیل خرید')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_checkout.css') }}">
@endpush

@section('content')
    <ol class="co-steps">
        <li class="is-done">سبد خرید</li>
        <li class="is-active">اطلاعات ارسال</li>
        <li>پرداخت</li>
    </ol>

    <form class="co">
        <div class="co-main">
            <section class="co-box">
                <h2><span class="co-num">۱</span>اطلاعات گیرنده</h2>
                <div class="co-fields">
                    <label class="">نام و نام خانوادگی<input type="text" name="name" autocomplete="name" required></label>
                    <label class="">کد ملی<input type="text" name="national_code" inputmode="numeric" maxlength="10" pattern="[0-9]{10}" dir="ltr" required></label>
                    <label class="">موبایل<input type="tel" name="mobile" autocomplete="tel" dir="ltr" required></label>
                    <label class="">کد پستی<input type="text" name="postal_code" inputmode="numeric" maxlength="10" dir="ltr" required></label>
                </div>
            </section>
            <section class="co-box">
                <h2><span class="co-num">۲</span>نشانی تحویل</h2>
                <div class="co-fields">
                    <label class="">استان<input type="text" name="province" required></label>
                    <label class="">شهر<input type="text" name="city" required></label>
                    <label class="co-wide">نشانی کامل<textarea name="address" rows="3" required></textarea></label>
                    <label class="">پلاک<input type="text" name="plaque" ></label>
                    <label class="">واحد<input type="text" name="unit" ></label>
                </div>
            </section>
            <section class="co-box">
                <h2><span class="co-num">۳</span>روش ارسال</h2>
                    <label class="co-option"><input type="radio" name="shipping" checked><span><strong>پست پیشتاز</strong><small>۲ تا ۴ روز کاری</small></span><em>۵۰٬۰۰۰ تومان</em></label>
                    <label class="co-option"><input type="radio" name="shipping" ><span><strong>تیپاکس</strong><small>۱ تا ۲ روز کاری</small></span><em>پس‌کرایه</em></label>
            </section>
            <section class="co-box">
                <h2><span class="co-num">۴</span>توضیحات سفارش</h2>
                <label class="co-wide">اگر نکته‌ای دارید بنویسید (اختیاری)<textarea name="notes" rows="4" maxlength="500" placeholder="مثلاً زمان مناسب تحویل"></textarea></label>
            </section>
        </div>

        <aside class="co-box co-summary">
            <h2>خلاصه سفارش</h2>
            <p class="co-row"><span>جمع کالاها</span><span>۱٬۲۰۰٬۰۰۰ تومان</span></p>
            <p class="co-row"><span>هزینه ارسال</span><span>۵۰٬۰۰۰ تومان</span></p>
            <p class="co-row co-total"><span>قابل پرداخت</span><span>۱٬۲۵۰٬۰۰۰ تومان</span></p>
            <button type="button" class="co-pay">ادامه و پرداخت</button>
            <a class="co-back" href="{{ route('panel.cart') }}">بازگشت به سبد خرید</a>
        </aside>
    </form>
@endsection
