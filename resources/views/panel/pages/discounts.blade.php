@extends('panel.layouts.panel')

@section('title', 'کدهای تخفیف من')
@section('page-title', 'کدهای تخفیف من')
@section('page-subtitle', 'کدهای فعال و تاریخ‌گذشته حساب شما')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_discounts.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">کدهای تخفیف</h1>
            <p class="page-subtitle">کد تخفیف را در سبد خرید یا صفحه پرداخت وارد کنید</p>
        </div>
        <span class="badge badge-users">۳ کد فعال</span>
    </div>

    @php
        // Sample coupons for the appearance only
        $coupons = [
            ['code' => 'WELCOME10', 'percent' => '۱۰', 'title' => 'تخفیف خوش‌آمدگویی', 'min' => 'حداقل خرید ۵۰۰٬۰۰۰ تومان', 'expires' => '۱۴۰۵/۱۰/۱۵', 'cap' => 'حداکثر ۲۰۰٬۰۰۰ تومان'],
            ['code' => 'WINTER15', 'percent' => '۱۵', 'title' => 'تخفیف خرید زمستانه', 'min' => 'حداقل خرید ۱٬۰۰۰٬۰۰۰ تومان', 'expires' => '۱۴۰۵/۱۰/۱۰', 'cap' => 'حداکثر ۳۵۰٬۰۰۰ تومان'],
            ['code' => 'APP20', 'percent' => '۲۰', 'title' => 'تخفیف ویژه اپلیکیشن', 'min' => 'حداقل خرید ۸۰۰٬۰۰۰ تومان', 'expires' => '۱۴۰۵/۱۱/۰۱', 'cap' => 'حداکثر ۵۰۰٬۰۰۰ تومان'],
        ];
    @endphp

    <div class="coupon-grid">
        @foreach ($coupons as $coupon)
            <article class="coupon-card">
                <span class="coupon-percent">
                    {{ $coupon['percent'] }}٪
                    <small>تخفیف</small>
                </span>
                <div class="coupon-info">
                    <strong>{{ $coupon['title'] }}</strong>
                    <small>{{ $coupon['min'] }} · {{ $coupon['cap'] }}</small>
                    <small>اعتبار تا {{ $coupon['expires'] }}</small>
                    <div class="coupon-code">
                        <code>{{ $coupon['code'] }}</code>
                        <button type="button" class="coupon-copy" data-copy-code="{{ $coupon['code'] }}">کپی کد</button>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <section class="card">
        <header class="card-head">
            <h2>کدهای استفاده‌شده و منقضی</h2>
            <span class="badge badge-users">۲ کد</span>
        </header>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>کد</th>
                        <th>عنوان</th>
                        <th>تخفیف</th>
                        <th>وضعیت</th>
                        <th>تاریخ</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="کد"><code class="coupon-code-text">SUMMER20</code></td>
                        <td data-label="عنوان">تخفیف تابستانه</td>
                        <td data-label="تخفیف">۲۰٪</td>
                        <td data-label="وضعیت"><span class="badge badge-success">استفاده شده</span></td>
                        <td data-label="تاریخ">۱۴۰۵/۰۸/۱۲</td>
                    </tr>
                    <tr>
                        <td data-label="کد"><code class="coupon-code-text">SPRING5</code></td>
                        <td data-label="عنوان">تخفیف بهاره</td>
                        <td data-label="تخفیف">۵٪</td>
                        <td data-label="وضعیت"><span class="badge badge-danger">منقضی شده</span></td>
                        <td data-label="تاریخ">۱۴۰۵/۰۶/۳۱</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/user_discounts.js') }}" defer></script>
@endpush
