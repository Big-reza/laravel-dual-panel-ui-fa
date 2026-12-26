{{-- Expandable order card, shared by the three order pages.
     Pass $order: number, date, status, status_label, status_class, kind,
     items[], shipping, discount, total, tracking, note, invoice_note,
     deadline (seconds, optional), expired (bool, optional). --}}
@php
    $order = array_merge([
        'kind' => 'سفارش',
        'items' => [],
        'shipping' => null,
        'discount' => null,
        'tracking' => null,
        'note' => null,
        'invoice_note' => null,
        'deadline' => null,
        'expired' => false,
    ], $order);
@endphp

<details class="order-card" data-order data-status="{{ $order['status'] }}">
    <summary class="order-summary">
        <span class="order-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                <path d="M3.3 7L12 12l8.7-5"/>
                <path d="M12 22V12"/>
            </svg>
        </span>

        <span class="order-main">
            <strong>{{ $order['kind'] }} #{{ $order['number'] }}</strong>
            <small>{{ $order['date'] }} · {{ count($order['items']) }} قلم کالا</small>
        </span>

        <span class="order-amount">
            <small>مبلغ کل</small>
            <strong>{{ $order['total'] }} تومان</strong>
        </span>

        <span class="badge {{ $order['status_class'] }}">{{ $order['status_label'] }}</span>

        <svg class="order-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 9l6 6 6-6"/>
        </svg>
    </summary>

    <div class="order-body">
        <ul class="order-items">
            @foreach ($order['items'] as $item)
                <li>
                    <span class="order-thumb tone-{{ $item['tone'] ?? 1 }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                            <path d="M3.3 7L12 12l8.7-5M12 22V12"/>
                        </svg>
                    </span>
                    <span class="order-item-info">
                        <strong>{{ $item['name'] }}</strong>
                        <small>{{ $item['meta'] ?? '' }} × {{ $item['qty'] }}</small>
                    </span>
                    <b>{{ $item['total'] }} تومان</b>
                </li>
            @endforeach

            @if ($order['shipping'])
                <li class="order-row">
                    <span>هزینه ارسال</span>
                    <b>{{ $order['shipping'] }} تومان</b>
                </li>
            @endif

            @if ($order['discount'])
                <li class="order-row">
                    <span>تخفیف</span>
                    <b class="is-off">−{{ $order['discount'] }} تومان</b>
                </li>
            @endif

            <li class="order-row is-total">
                <span>مبلغ قابل پرداخت</span>
                <b>{{ $order['total'] }} تومان</b>
            </li>
        </ul>

        @if ($order['tracking'])
            <div class="order-note">
                <span>کد رهگیری مرسوله:</span>
                <b class="order-tracking" dir="ltr">{{ $order['tracking'] }}</b>
            </div>
        @endif

        @if ($order['note'])
            <div class="order-note">
                <span>یادداشت شما:</span>
                <b>{{ $order['note'] }}</b>
            </div>
        @endif

        @if ($order['invoice_note'])
            <div class="order-note">
                <span>توضیحات فاکتور:</span>
                <b>{{ $order['invoice_note'] }}</b>
            </div>
        @endif

        @if ($order['deadline'])
            <div class="order-note">
                <span>مهلت پرداخت:</span>
                <b class="order-deadline" data-countdown="{{ $order['deadline'] }}">در حال محاسبه...</b>
            </div>
        @endif

        @if ($order['expired'])
            <div class="order-note is-danger">
                <span>مهلت پرداخت این {{ $order['kind'] }} تمام شده است.</span>
            </div>
        @endif

        <div class="order-actions">
            <a href="{{ route('panel.orders.show', ['id' => $order['id'] ?? 1]) }}" class="btn btn-soft btn-sm">جزئیات کامل</a>
            @if ($order['status'] === 'pending' && ! $order['expired'])
                <button type="button" class="btn btn-primary btn-sm" data-toast="اتصال به درگاه پرداخت (فقط ظاهر)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="6" width="18" height="13" rx="2"/>
                        <path d="M3 10h18"/>
                    </svg>
                    پرداخت آنلاین
                </button>
                <button type="button" class="btn btn-soft btn-sm" data-toast="استعلام پرداخت (فقط ظاهر)">استعلام پرداخت</button>
            @endif

            @if ($order['expired'])
                <a href="{{ route('panel.tickets.create') }}" class="btn btn-outline btn-sm">درخواست فعال‌سازی مجدد</a>
            @endif

            @if ($order['status'] === 'processing')
                <a href="{{ route('panel.tickets.create') }}" class="btn btn-outline btn-sm">سوال از پشتیبانی</a>
            @endif

            @if ($order['status'] === 'shipped')
                <button type="button" class="btn btn-primary btn-sm" data-toast="تحویل سفارش ثبت شد (فقط ظاهر)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12l5 5L20 7"/>
                    </svg>
                    تحویل گرفتم
                </button>
                <button type="button" class="btn btn-outline btn-sm" data-toast="پیگیری مرسوله (فقط ظاهر)">پیگیری مرسوله</button>
            @endif

            @if ($order['status'] === 'delivered')
                <a href="{{ route('panel.reviews') }}" class="btn btn-outline btn-sm">ثبت نظر</a>
                <button type="button" class="btn btn-soft btn-sm" data-toast="خرید مجدد (فقط ظاهر)">خرید مجدد</button>
            @endif

            @if ($order['status'] === 'canceled')
                <button type="button" class="btn btn-outline btn-sm" data-toast="خرید مجدد (فقط ظاهر)">خرید مجدد</button>
            @endif
        </div>
    </div>
</details>
