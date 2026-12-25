{{-- Signed-in admin, shown in the user menu --}}
@php
    $topUser = auth()->user();
    $topName = data_get($topUser, 'name') ?: 'مدیر سیستم';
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
        <small>@yield('page-subtitle', 'پنل مدیریت فروشگاه')</small>
    </div>

    <div class="topbar-actions">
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
                                        <strong>سفارش جدید #۱۰۲۵ ثبت شد</strong>
                                        <small>۵ دقیقه پیش</small>
                                    </span>
                    </li>
                    <li class="notif-item is-unread">
                        <span class="notif-dot"></span>
                        <span class="notif-body">
                                        <strong>پیام تماس جدید از سوی کاربر نمونه</strong>
                                        <small>۱ ساعت پیش</small>
                                    </span>
                    </li>
                    <li class="notif-item">
                        <span class="notif-dot"></span>
                        <span class="notif-body">
                                        <strong>موجودی یکی از محصولات به پایان رسید</strong>
                                        <small>دیروز</small>
                                    </span>
                    </li>
                    <li class="notif-item">
                        <span class="notif-dot"></span>
                        <span class="notif-body">
                                        <strong>گزارش فروش هفتگی آماده شد</strong>
                                        <small>۲ روز پیش</small>
                                    </span>
                    </li>
                </ul>
                <a href="#" class="notif-all">مشاهده همه اعلان‌ها</a>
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
                                <small>دسترسی کامل</small>
                            </span>
                <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 9l6 6 6-6"/>
                </svg>
            </summary>
            <div class="dropdown-menu" data-dropdown-menu>
                <a href="{{ route('admin.profile') }}">حساب کاربری</a>
                <a href="{{ route('admin.contacts') }}">پیام‌های تماس</a>
                <a href="{{ route('home') }}">صفحه اصلی سایت</a>
                <a href="{{ route('admin.login') }}" class="danger">خروج از حساب</a>
            </div>
        </details>
    </div>
</header>
