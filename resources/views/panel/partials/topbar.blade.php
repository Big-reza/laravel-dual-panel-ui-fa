{{-- Signed-in user, shown in the user menu --}}
@php
    $topUser = auth()->user();
    $topName = data_get($topUser, 'name') ?: 'کاربر مهمان';
    $topAvatar = data_get($topUser, 'avatar'); // Path inside the public storage disk
@endphp
<header class="panel-topbar">
    <label for="navDrawer" class="menu-toggle toggle-mobile" tabindex="0" role="button" aria-label="نمایش منو" title="نمایش منو">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </label>
    <label for="sidebarHidden" class="menu-toggle toggle-desktop" tabindex="0" role="button" aria-label="نمایش منو" title="نمایش منو">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </label>

    <div class="topbar-title">
        <span>@yield('page-title', 'داشبورد')</span>
        <small>@yield('page-subtitle', 'پنل کاربری فروشگاه')</small>
    </div>

    <div class="topbar-actions">
        <a href="{{ route('panel.cart') }}" class="icon-btn {{ request()->routeIs('panel.cart') ? 'is-active' : '' }}" aria-label="سبد خرید" title="سبد خرید">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 4h2l2.4 11a2 2 0 0 0 2 1.6h8.2a2 2 0 0 0 2-1.5L21 8H6"/>
                <circle cx="10" cy="20" r="1.4"/>
                <circle cx="17" cy="20" r="1.4"/>
            </svg>
            <span class="icon-count">۳</span>
        </a>

        <details class="notif-menu" name="topMenu" data-dropdown>
            <summary class="icon-btn" aria-label="اعلان‌ها" title="اعلان‌ها">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
                <span class="dot"></span>
            </summary>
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
        </details>

        <details class="user-menu" name="topMenu" data-dropdown>
            <summary class="user-chip">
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
            </summary>
            <div class="dropdown-menu" data-dropdown-menu>
                <a href="{{ route('panel.dashboard') }}">داشبورد</a>
                <a href="{{ route('panel.cart') }}">سبد خرید</a>
                <a href="{{ route('panel.profile') }}">ویرایش حساب</a>
                <a href="{{ route('admin.dashboard') }}">پنل مدیریت</a>
                <a href="{{ route('home') }}">صفحه اصلی سایت</a>
                <a href="{{ route('panel.login') }}" class="danger">خروج از حساب</a>
            </div>
        </details>
    </div>
</header>
