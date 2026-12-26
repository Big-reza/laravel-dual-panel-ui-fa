@extends('panel.layouts.panel')

@section('title', 'اعلان‌ها')
@section('page-title', 'اعلان‌ها')
@section('page-subtitle', 'تازه‌ترین رویدادهای حساب شما')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_notifications.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">اعلان‌ها</h1>
            <p class="page-subtitle">سفارش‌ها، پیام‌ها و کدهای تخفیف حساب شما</p>
        </div>
        <button type="button" class="btn btn-outline" data-read-all>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>
            خواندن همه
        </button>
    </div>

    <div class="notif-toolbar">
        <div class="filter-tabs" data-notif-tabs>
            <button type="button" class="filter-tab is-active" data-filter="all">همه</button>
            <button type="button" class="filter-tab" data-filter="unread">خوانده‌نشده</button>
        </div>
        <span class="badge badge-users"><span data-notif-unread>۲</span> خوانده‌نشده</span>
    </div>

    <div class="notif-page-list" data-notif-list>
        @php
            // Sample notifications for the appearance only
            $notifications = [
                ['title' => 'سفارش #۱۰۲۴ شما ارسال شد', 'text' => 'مرسوله با پست پیشتاز تحویل داده شد. کد رهگیری را در صفحه سفارش ببینید.', 'time' => '۵ دقیقه پیش', 'unread' => true, 'tone' => 'sky'],
                ['title' => 'پاسخ پیام پشتیبانی آماده است', 'text' => 'کارشناس پشتیبانی به تیکت «سفارش من هنوز ارسال نشده است» پاسخ داد.', 'time' => '۲ ساعت پیش', 'unread' => true, 'tone' => 'indigo'],
                ['title' => 'کد تخفیف ۱۰٪ برای شما فعال شد', 'text' => 'کد WELCOME10 تا ۱۴۰۵/۱۰/۱۵ برای خریدهای بالای ۵۰۰٬۰۰۰ تومان معتبر است.', 'time' => 'دیروز', 'unread' => false, 'tone' => 'green'],
                ['title' => 'سفارش #۱۰۲۲ تحویل شد', 'text' => 'نظر شما درباره کالاهای این سفارش به دیگران کمک می‌کند.', 'time' => '۳ روز پیش', 'unread' => false, 'tone' => 'amber'],
            ];
        @endphp

        @foreach ($notifications as $item)
            <article class="notif-row {{ $item['unread'] ? 'is-unread' : '' }}" data-notif-row data-read="{{ $item['unread'] ? '0' : '1' }}">
                <span class="notif-icon tone-{{ $item['tone'] }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                </span>
                <div class="notif-row-body">
                    <strong>{{ $item['title'] }}</strong>
                    <p>{{ $item['text'] }}</p>
                    <small>{{ $item['time'] }}</small>
                </div>
                <button type="button" class="notif-mark" data-notif-mark>خواندم</button>
            </article>
        @endforeach
    </div>

    <div class="card">
        <div class="empty-state" data-notif-empty hidden>
            <span class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
            </span>
            <strong>اعلانی پیدا نشد</strong>
            <span>اعلان جدیدی در این بخش نیست.</span>
        </div>
    </div>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/user_notifications.js') }}" defer></script>
@endpush
