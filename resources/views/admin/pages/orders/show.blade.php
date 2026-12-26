@extends('admin.layouts.panel')

@section('title', 'جزئیات سفارش #۱۰۲۵')
@section('page-title', 'جزئیات سفارش')
@section('page-subtitle', 'مشاهده، تغییر وضعیت و ثبت اطلاعات ارسال')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_orders.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_order-show.css') }}">
@endpush

@section('content')
    @php
        // Sample order data for the appearance only
        $order = [
            'number' => '۱۰۲۵',
            'date' => '۱۴۰۵/۱۰/۰۳ · ۱۴:۲۵',
            'status' => 'processing',
            'status_label' => 'در حال پردازش',
            'status_class' => 'badge-admin',
            'customer' => ['name' => 'سارا محمدی', 'username' => 'sara', 'phone' => '۰۹۱۲۳۴۵۶۷۸۹', 'email' => 'sara@shop.test'],
            'address' => ['receiver' => 'سارا محمدی', 'text' => 'تهران، خیابان نمونه، کوچه دوم، پلاک ۱۲، واحد ۴', 'postal' => '۱۹۸۷۶۵۴۳۲۱'],
            'items' => [
                ['name' => 'کیبورد مکانیکال گیمینگ', 'sku' => 'SKU-1006', 'qty' => '۱', 'unit' => '۱٬۶۵۰٬۰۰۰', 'total' => '۱٬۶۵۰٬۰۰۰'],
                ['name' => 'پاوربانک ۲۰٬۰۰۰ میلی‌آمپر', 'sku' => 'SKU-1008', 'qty' => '۱', 'unit' => '۵۲۰٬۰۰۰', 'total' => '۵۲۰٬۰۰۰'],
            ],
            'subtotal' => '۲٬۱۷۰٬۰۰۰',
            'shipping_cost' => '۸۵٬۰۰۰',
            'discount' => null,
            'total' => '۲٬۲۵۵٬۰۰۰',
            'payment' => 'پرداخت آنلاین',
            'payment_status' => 'پرداخت شده',
            'shipping_method' => 'پست پیشتاز',
            'tracking' => '',
            'note' => 'اگر امکان دارد قبل از ارسال تماس بگیرید.',
        ];
        $statuses = ['pending' => 'در انتظار پرداخت', 'processing' => 'در حال پردازش', 'shipped' => 'ارسال شده', 'delivered' => 'تحویل شده', 'canceled' => 'لغو شده'];
    @endphp

    <div class="page-head">
        <div>
            <h1 class="page-title">سفارش #{{ $order['number'] }}</h1>
            <p class="page-subtitle">{{ $order['date'] }} · {{ count($order['items']) }} قلم کالا</p>
        </div>
        <div class="toolbar">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline">بازگشت به لیست</a>
            <button type="button" class="btn btn-soft" data-toast="چاپ فاکتور (فقط ظاهر)">چاپ فاکتور</button>
        </div>
    </div>

    <div class="order-detail-grid">
        <div class="order-detail-main">
            {{-- Status + progress --}}
            <section class="card">
                <div class="order-status-bar">
                    <label for="order-status">وضعیت سفارش</label>
                    <select class="form-select" id="order-status" data-order-status>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected($value === $order['status'])>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="button" class="btn btn-primary" data-order-status-save>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>
                        ذخیره وضعیت
                    </button>
                </div>
                <ol class="order-steps">
                    <li class="is-done">ثبت سفارش<small>۱۴۰۵/۱۰/۰۳</small></li>
                    <li class="is-done">پرداخت<small>۱۴۰۵/۱۰/۰۳</small></li>
                    <li class="is-current">در حال پردازش<small>در انبار</small></li>
                    <li>ارسال و تحویل<small>—</small></li>
                </ol>
            </section>

            {{-- Items --}}
            <section class="card">
                <header class="card-head">
                    <h2>کالاهای سفارش</h2>
                    <span class="badge badge-admin">{{ count($order['items']) }} قلم</span>
                </header>
                <div class="table-wrap">
                    <table class="table order-table">
                        <thead>
                            <tr>
                                <th>کالا</th>
                                <th>تعداد</th>
                                <th>قیمت واحد</th>
                                <th>جمع</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order['items'] as $item)
                                <tr>
                                    <td>
                                        <div class="order-prod">
                                            <span class="order-prod-icon">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                                                    <path d="M3.3 7L12 12l8.7-5M12 22V12"/>
                                                </svg>
                                            </span>
                                            <span class="order-prod-info">
                                                <strong>{{ $item['name'] }}</strong>
                                                <small>{{ $item['sku'] }}</small>
                                            </span>
                                        </div>
                                    </td>
                                    <td>{{ $item['qty'] }}</td>
                                    <td>{{ $item['unit'] }} تومان</td>
                                    <td><b>{{ $item['total'] }} تومان</b></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <ul class="order-totals">
                    <li><span>جمع کالاها</span><b>{{ $order['subtotal'] }} تومان</b></li>
                    <li><span>هزینه ارسال</span><b>{{ $order['shipping_cost'] }} تومان</b></li>
                    @if ($order['discount'])
                        <li><span>تخفیف</span><b>−{{ $order['discount'] }} تومان</b></li>
                    @endif
                    <li class="is-total"><span>مبلغ نهایی</span><b>{{ $order['total'] }} تومان</b></li>
                </ul>
            </section>

            {{-- Internal note --}}
            <section class="card form-card">
                <header class="card-head">
                    <h2>یادداشت داخلی</h2>
                    <span class="badge badge-admin">فقط برای مدیران</span>
                </header>
                <div class="form-grid">
                    <div class="form-group is-full">
                        <label class="form-label" for="order-internal-note">یادداشت</label>
                        <textarea class="form-textarea" id="order-internal-note" placeholder="توضیح داخلی درباره این سفارش..."></textarea>
                        <span class="form-hint">یادداشت شما برای مشتری نمایش داده نمی‌شود.</span>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-primary" data-toast="یادداشت ذخیره شد (فقط ظاهر)">ذخیره یادداشت</button>
                </div>
            </section>
        </div>

        <aside class="order-detail-side">
            {{-- Customer --}}
            <section class="card">
                <div class="side-block">
                    <h3>مشتری</h3>
                    <div class="kv">
                        <div class="kv-row"><span>نام</span><b>{{ $order['customer']['name'] }}</b></div>
                        <div class="kv-row"><span>نام کاربری</span><b dir="ltr">{{ $order['customer']['username'] }}</b></div>
                        <div class="kv-row"><span>موبایل</span><b dir="ltr">{{ $order['customer']['phone'] }}</b></div>
                        <div class="kv-row"><span>ایمیل</span><b dir="ltr">{{ $order['customer']['email'] }}</b></div>
                    </div>
                    <div class="side-links">
                        <a href="{{ route('admin.users.index') }}" class="table-link">مشاهده پرونده کاربر</a>
                        <a href="{{ route('admin.tickets.index') }}" class="table-link">تیکت‌های کاربر</a>
                    </div>
                </div>
            </section>

            {{-- Shipping address --}}
            <section class="card">
                <div class="side-block">
                    <h3>آدرس ارسال</h3>
                    <div class="kv">
                        <div class="kv-row"><span>گیرنده</span><b>{{ $order['address']['receiver'] }}</b></div>
                    </div>
                    <p class="side-text">{{ $order['address']['text'] }}</p>
                    <div class="kv">
                        <div class="kv-row"><span>کد پستی</span><b dir="ltr">{{ $order['address']['postal'] }}</b></div>
                    </div>
                </div>
            </section>

            {{-- Payment and shipping --}}
            <section class="card form-card">
                <div class="side-block">
                    <h3>پرداخت و ارسال</h3>
                    <div class="kv">
                        <div class="kv-row"><span>روش پرداخت</span><b>{{ $order['payment'] }}</b></div>
                        <div class="kv-row"><span>وضعیت پرداخت</span><b><span class="badge badge-success">{{ $order['payment_status'] }}</span></b></div>
                        <div class="kv-row"><span>روش ارسال</span><b>{{ $order['shipping_method'] }}</b></div>
                    </div>
                </div>
                <div class="form-grid side-form">
                    <div class="form-group is-full">
                        <label class="form-label" for="order-tracking">کد رهگیری مرسوله</label>
                        <div class="side-inline">
                            <input type="text" class="form-input" id="order-tracking" value="{{ $order['tracking'] }}" placeholder="IR-..." dir="ltr">
                            <button type="button" class="btn btn-soft" data-toast="کد رهگیری ذخیره شد (فقط ظاهر)">ثبت</button>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Customer note --}}
            @if ($order['note'])
                <section class="card">
                    <div class="side-block">
                        <h3>یادداشت مشتری</h3>
                        <p class="side-text">{{ $order['note'] }}</p>
                    </div>
                </section>
            @endif
        </aside>
    </div>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_orders.js') }}" defer></script>
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_order-show.js') }}" defer></script>
@endpush
