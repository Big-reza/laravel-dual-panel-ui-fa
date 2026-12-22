{{-- Signed-in user, shown in the user menu --}}
@php
    $topUser = auth()->user();
    $topName = data_get($topUser, 'name') ?: 'کاربر مهمان';
    $topAvatar = data_get($topUser, 'avatar'); // Path inside the public storage disk
@endphp
<header class="panel-topbar">
    <button type="button" class="menu-toggle" data-sidebar-toggle aria-label="نمایش منو" title="نمایش منو">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    <div class="topbar-title">
        <span>@yield('page-title', 'داشبورد')</span>
        <small>@yield('page-subtitle', 'پنل کاربری فروشگاه')</small>
    </div>

    <div class="topbar-actions">
        <div class="notif-menu" data-dropdown>
            <button type="button" class="icon-btn" data-dropdown-toggle aria-label="اعلان‌ها" aria-expanded="false" title="اعلان‌ها">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
                <span class="dot"></span>
            </button>
            <div class="notif-panel" data-dropdown-menu>
                <div class="notif-head">
                    <strong>اعلان‌ها</strong>
                    <span>۲ جدید</span>
                </div>
                <ul class="notif-list">
                    <li class="notif-item is-unread">
                        <span class="notif-dot"></span>
                        <span class="notif-body">
                                        <strong>سفارش #۱۰۲۴ شما ارسال شد</strong>
                                        <small>۵ دقیقه پیش</small>
                                    </span>
                    </li>
                    <li class="notif-item is-unread">
                        <span class="notif-dot"></span>
                        <span class="notif-body">
                                        <strong>پاسخ پیام پشتیبانی آماده است</strong>
                                        <small>۲ ساعت پیش</small>
                                    </span>
                    </li>
                    <li class="notif-item">
                        <span class="notif-dot"></span>
                        <span class="notif-body">
                                        <strong>کد تخفیف ۱۰٪ برای شما فعال شد</strong>
                                        <small>دیروز</small>
                                    </span>
                    </li>
                    <li class="notif-item">
                        <span class="notif-dot"></span>
                        <span class="notif-body">
                                        <strong>سفارش #۱۰۲۲ تحویل شد</strong>
                                        <small>۳ روز پیش</small>
                                    </span>
                    </li>
                </ul>
                <a href="{{ route('panel.notifications') }}" class="notif-all">مشاهده همه اعلان‌ها</a>
            </div>
        </div>

        <div class="user-menu" data-dropdown>
            <button type="button" class="user-chip" data-dropdown-toggle>
                            <span class="user-avatar">
                                @if ($topAvatar)
                                    <img src="{{ asset('storage/' . $topAvatar) }}" alt="">
                                @else
                                    {{ mb_substr($topName, 0, 1) }}
                                @endif
                            </span>
                <span class="user-meta">
                                <strong>{{ $topName }}</strong>
                                <small>حساب کاربری</small>
                            </span>
                <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 9l6 6 6-6"/>
                </svg>
            </button>
            <div class="dropdown-menu" data-dropdown-menu>
                <a href="{{ route('panel.dashboard') }}">داشبورد</a>
                <a href="{{ route('home') }}">صفحه اصلی سایت</a>
                <a href="{{ route('panel.login') }}" class="danger">خروج از حساب</a>
            </div>
        </div>
    </div>
</header>
