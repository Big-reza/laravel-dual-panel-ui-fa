{{-- Sidebar (right side in RTL) --}}
<aside class="panel-sidebar" id="panelSidebar" aria-label="منوی پنل مدیریت">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link" title="پنل مدیریت">
                    <span class="brand-logo">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 10v10h16V10"/>
                            <path d="M3 10l2-6h14l2 6H3z"/>
                            <path d="M10 20v-5h4v5"/>
                        </svg>
                    </span>
            <span class="brand-text">
                        <strong>پنل مدیریت</strong>
                        <small>فروشگاه آنلاین</small>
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
        <span class="nav-label">مدیریت</span>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" title="داشبورد">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            <span class="nav-text">داشبورد</span>
        </a>

        <details class="nav-item has-submenu" {{ request()->routeIs('admin.users.*') ? 'open' : '' }}>
            <summary class="nav-link nav-parent {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}" title="کاربران">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <span class="nav-text">کاربران</span>
                <svg class="nav-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 9l6 6 6-6"/>
                </svg>
            </summary>
            <div class="nav-submenu">
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.index') ? 'is-active' : '' }}"><span>لیست کاربران</span></a>
                <a href="{{ route('admin.users.create') }}" class="{{ request()->routeIs('admin.users.create') ? 'is-active' : '' }}"><span>افزودن کاربر</span></a>
                <a href="{{ route('admin.users.roles') }}" class="{{ request()->routeIs('admin.users.roles') ? 'is-active' : '' }}"><span>دسترسی‌ها</span></a>
            </div>
        </details>

        <details class="nav-item has-submenu" {{ request()->routeIs('admin.products.*') ? 'open' : '' }}>
            <summary class="nav-link nav-parent {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}" title="محصولات">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                    <path d="M3.3 7L12 12l8.7-5"/>
                    <path d="M12 22V12"/>
                </svg>
                <span class="nav-text">محصولات</span>
                <svg class="nav-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 9l6 6 6-6"/>
                </svg>
            </summary>
            <div class="nav-submenu">
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.index') ? 'is-active' : '' }}"><span>همه محصولات</span></a>
                <a href="{{ route('admin.products.create') }}" class="{{ request()->routeIs('admin.products.create') ? 'is-active' : '' }}"><span>افزودن محصول</span></a>
                <a href="{{ route('admin.products.categories') }}" class="{{ request()->routeIs('admin.products.categories') ? 'is-active' : '' }}"><span>دسته‌بندی‌ها</span></a>
            </div>
        </details>

        <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}" title="سفارش‌ها">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"/>
                <path d="M3 6h18"/>
                <path d="M16 10a4 4 0 0 1-8 0"/>
            </svg>
            <span class="nav-text">سفارش‌ها</span>
        </a>

        <span class="nav-label">ارتباطات</span>
        <a href="{{ route('admin.contacts') }}" class="nav-link {{ request()->routeIs('admin.contacts') ? 'is-active' : '' }}" title="پیام‌های تماس">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="4" width="20" height="16" rx="2"/>
                <path d="M22 6l-10 7L2 6"/>
            </svg>
            <span class="nav-text">پیام‌های تماس</span>
            <span class="nav-badge">جدید</span>
        </a>

                <span class="nav-label">فروش و بازاریابی</span>
                <a href="{{ route('admin.reports') }}" class="nav-link {{ request()->routeIs('admin.reports') ? 'is-active' : '' }}" title="گزارش فروش">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg>
                    <span class="nav-text">گزارش فروش</span>
                </a>
                <a href="{{ route('admin.discounts') }}" class="nav-link {{ request()->routeIs('admin.discounts') ? 'is-active' : '' }}" title="کدهای تخفیف">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 18L18 6"/><circle cx="7" cy="7" r="2"/><circle cx="17" cy="17" r="2"/></svg>
                    <span class="nav-text">کدهای تخفیف</span>
                </a>
                <a href="{{ route('admin.banners') }}" class="nav-link {{ request()->routeIs('admin.banners') ? 'is-active' : '' }}" title="بنرها">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 16l5-5 5 5 3-3 5 5"/></svg>
                    <span class="nav-text">بنرها</span>
                </a>
                <a href="{{ route('admin.shipping') }}" class="nav-link {{ request()->routeIs('admin.shipping') ? 'is-active' : '' }}" title="روش‌های ارسال">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/></svg>
                    <span class="nav-text">روش‌های ارسال</span>
                </a>
    </nav>

    {{-- Bottom block: general links and signed-in admin --}}
    @php
        $adminUser = auth()->user();
        $adminName = data_get($adminUser, 'name') ?: 'مدیر سایت';
        $adminAvatar = data_get($adminUser, 'avatar'); // Path inside the public storage disk
    @endphp
    <div class="sidebar-bottom">
        <a href="{{ route('admin.settings') }}" class="nav-link {{ request()->routeIs('admin.settings') ? 'is-active' : '' }}" title="تنظیمات">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/>
            </svg>
            <span class="nav-text">تنظیمات</span>
        </a>
        <a href="{{ route('home') }}" class="nav-link" title="صفحه اصلی سایت">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 10.5L12 3l9 7.5"/>
                <path d="M5 9.5V21h14V9.5"/>
                <path d="M9 21v-6h6v6"/>
            </svg>
            <span class="nav-text">صفحه اصلی سایت</span>
        </a>
        <a href="{{ route('admin.login') }}" class="nav-link is-danger" title="خروج از حساب">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <path d="M16 17l5-5-5-5"/>
                <path d="M21 12H9"/>
            </svg>
            <span class="nav-text">خروج از حساب</span>
        </a>

        <a href="{{ route('admin.settings') }}" class="sidebar-profile" title="{{ $adminName }}">
                    <span class="profile-avatar">
                        @if ($adminAvatar)
                            <img src="{{ asset('storage/' . $adminAvatar) }}" alt="">
                        @else
                            {{ mb_substr($adminName, 0, 1) }}
                        @endif
                    </span>
            <span class="profile-info">
                        <strong>{{ $adminName }}</strong>
                        <small>مدیر</small>
                    </span>
        </a>
    </div>
</aside>
