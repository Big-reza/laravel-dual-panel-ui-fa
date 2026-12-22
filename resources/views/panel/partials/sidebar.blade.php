{{-- Sidebar (right side in RTL) --}}
<aside class="panel-sidebar" id="panelSidebar" aria-label="منوی پنل کاربری">
    <div class="sidebar-brand">
        <a href="{{ route('panel.dashboard') }}" class="brand-link" title="پنل کاربری">
                    <span class="brand-logo">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </span>
            <span class="brand-text">
                        <strong>پنل کاربری</strong>
                        <small>حساب من</small>
                    </span>
        </a>
        <div class="sidebar-actions">
            <button type="button" class="sidebar-btn sidebar-minimize" data-sidebar-minimize aria-label="کوچک کردن منو" title="کوچک کردن منو">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="16" rx="2.5"/>
                    <path d="M15 4v16"/>
                    <path d="M10 9l3 3-3 3"/>
                </svg>
            </button>
            <button type="button" class="sidebar-btn sidebar-close" data-sidebar-close aria-label="بستن منو" title="بستن منو">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </button>
        </div>
    </div>

    <nav class="sidebar-nav">
        <span class="nav-label">حساب کاربری</span>
        <a href="{{ route('panel.dashboard') }}" class="nav-link {{ request()->routeIs('panel.dashboard') ? 'is-active' : '' }}" title="داشبورد">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            <span class="nav-text">داشبورد</span>
        </a>

        <details class="nav-item has-submenu" {{ request()->routeIs('panel.orders.*') ? 'open' : '' }}>
            <summary class="nav-link nav-parent {{ request()->routeIs('panel.orders.*') ? 'is-active' : '' }}" title="سفارش‌های من">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"/>
                    <path d="M3 6h18"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
                <span class="nav-text">سفارش‌های من</span>
                <svg class="nav-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 9l6 6 6-6"/>
                </svg>
            </summary>
            <div class="nav-submenu">
                <a href="{{ route('panel.orders.index') }}" class="{{ request()->routeIs('panel.orders.index') ? 'is-active' : '' }}"><span>همه سفارش‌ها</span></a>
                <a href="{{ route('panel.orders.shipping') }}" class="{{ request()->routeIs('panel.orders.shipping') ? 'is-active' : '' }}"><span>در حال ارسال</span></a>
                <a href="{{ route('panel.orders.delivered') }}" class="{{ request()->routeIs('panel.orders.delivered') ? 'is-active' : '' }}"><span>تحویل شده</span></a>
            </div>
        </details>

        <a href="{{ route('panel.favorites') }}" class="nav-link {{ request()->routeIs('panel.favorites') ? 'is-active' : '' }}" title="علاقه‌مندی‌ها">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21.2l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.8z"/>
            </svg>
            <span class="nav-text">علاقه‌مندی‌ها</span>
        </a>
        <a href="{{ route('panel.messages') }}" class="nav-link {{ request()->routeIs('panel.messages') ? 'is-active' : '' }}" title="پیام‌های من">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            <span class="nav-text">پیام‌های من</span>
            <span class="nav-badge">۲</span>
        </a>

                <span class="nav-label">خرید و حساب</span>
                <a href="{{ route('panel.addresses') }}" class="nav-link {{ request()->routeIs('panel.addresses') ? 'is-active' : '' }}" title="آدرس‌های من">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-6-7-11a7 7 0 0 1 14 0c0 5-7 11-7 11z"/><circle cx="12" cy="10" r="2"/></svg>
                    <span class="nav-text">آدرس‌های من</span>
                </a>
                <a href="{{ route('panel.wallet') }}" class="nav-link {{ request()->routeIs('panel.wallet') ? 'is-active' : '' }}" title="کیف پول">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M16 12h5"/></svg>
                    <span class="nav-text">کیف پول</span>
                </a>
                <a href="{{ route('panel.reviews') }}" class="nav-link {{ request()->routeIs('panel.reviews') ? 'is-active' : '' }}" title="نظرات من">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l3 6 6 1-4 4 1 7-6-3-6 3 1-7-4-4 6-1z"/></svg>
                    <span class="nav-text">نظرات من</span>
                </a>
                <a href="{{ route('panel.notifications') }}" class="nav-link {{ request()->routeIs('panel.notifications') ? 'is-active' : '' }}" title="اعلان‌ها">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M10 21h4"/></svg>
                    <span class="nav-text">اعلان‌ها</span>
                </a>
    </nav>

    {{-- Bottom block: general links and signed-in user --}}
    @php
        $panelUser = auth()->user();
        $userName = data_get($panelUser, 'name') ?: 'کاربر';
        $userAvatar = data_get($panelUser, 'avatar'); // Path inside the public storage disk
    @endphp
    <div class="sidebar-bottom">
        <a href="{{ route('panel.profile') }}" class="nav-link {{ request()->routeIs('panel.profile') ? 'is-active' : '' }}" title="ویرایش حساب">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
            <span class="nav-text">ویرایش حساب</span>
        </a>
        <a href="{{ route('home') }}" class="nav-link" title="صفحه اصلی سایت">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 10.5L12 3l9 7.5"/>
                <path d="M5 9.5V21h14V9.5"/>
                <path d="M9 21v-6h6v6"/>
            </svg>
            <span class="nav-text">صفحه اصلی سایت</span>
        </a>
        <a href="{{ route('panel.login') }}" class="nav-link is-danger" title="خروج از حساب">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <path d="M16 17l5-5-5-5"/>
                <path d="M21 12H9"/>
            </svg>
            <span class="nav-text">خروج از حساب</span>
        </a>

        <a href="{{ route('panel.profile') }}" class="sidebar-profile" title="{{ $userName }}">
                    <span class="profile-avatar">
                        @if ($userAvatar)
                            <img src="{{ asset('storage/' . $userAvatar) }}" alt="">
                        @else
                            {{ mb_substr($userName, 0, 1) }}
                        @endif
                    </span>
            <span class="profile-info">
                        <strong>{{ $userName }}</strong>
                        <small>حساب کاربری</small>
                    </span>
        </a>
    </div>
</aside>
