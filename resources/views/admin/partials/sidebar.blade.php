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
            <label for="sidebarWide" class="sidebar-btn sidebar-minimize" tabindex="0" role="button" aria-label="کوچک یا بزرگ کردن منو" title="کوچک یا بزرگ کردن منو">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="16" rx="2.5"/>
                    <path d="M15 4v16"/>
                    <path d="M10 9l3 3-3 3"/>
                </svg>
            </label>
            <label for="navDrawer" class="sidebar-btn sidebar-close close-mobile" tabindex="0" role="button" aria-label="بستن منو" title="بستن منو">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </label>
            <label for="sidebarHidden" class="sidebar-btn sidebar-close close-desktop" tabindex="0" role="button" aria-label="بستن منو" title="بستن منو">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </label>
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

        <details class="nav-item has-submenu" name="sidebarMenu" {{ request()->routeIs('admin.users.*') ? 'data-current' : '' }}>
            <summary class="nav-link nav-parent {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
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
            <div class="nav-submenu" data-title="کاربران">
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.index') ? 'is-active' : '' }}"><span>لیست کاربران</span></a>
                <a href="{{ route('admin.users.create') }}" class="{{ request()->routeIs('admin.users.create') ? 'is-active' : '' }}"><span>افزودن کاربر</span></a>
                <a href="{{ route('admin.users.roles') }}" class="{{ request()->routeIs('admin.users.roles') ? 'is-active' : '' }}"><span>دسترسی‌ها</span></a>
            </div>
        </details>

        <details class="nav-item has-submenu" name="sidebarMenu" {{ request()->routeIs('admin.products.*') ? 'data-current' : '' }}>
            <summary class="nav-link nav-parent {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}">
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
            <div class="nav-submenu" data-title="محصولات">
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.index') ? 'is-active' : '' }}"><span>همه محصولات</span></a>
                <a href="{{ route('admin.products.create') }}" class="{{ request()->routeIs('admin.products.create') ? 'is-active' : '' }}"><span>افزودن محصول</span></a>
                <a href="{{ route('admin.products.categories') }}" class="{{ request()->routeIs('admin.products.categories') ? 'is-active' : '' }}"><span>دسته‌بندی‌ها</span></a>
                <a href="{{ route('admin.products.comments') }}" class="{{ request()->routeIs('admin.products.comments') ? 'is-active' : '' }}"><span>نظرات محصولات</span></a>
            </div>
        </details>

        <details class="nav-item has-submenu" name="sidebarMenu" {{ request()->routeIs('admin.orders.*') ? 'data-current' : '' }}>
            <summary class="nav-link nav-parent {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"/>
                    <path d="M3 6h18"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
                <span class="nav-text">سفارش‌ها</span>
                <svg class="nav-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 9l6 6 6-6"/>
                </svg>
            </summary>
            <div class="nav-submenu" data-title="سفارش‌ها">
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.index') ? 'is-active' : '' }}"><span>همه سفارش‌ها</span></a>
                <a href="{{ route('admin.orders.create') }}" class="{{ request()->routeIs('admin.orders.create') ? 'is-active' : '' }}"><span>ثبت سفارش / فاکتور</span></a>
            </div>
        </details>

        <span class="nav-label">محتوا</span>
        <details class="nav-item has-submenu" name="sidebarMenu" {{ request()->routeIs('admin.blog.*') ? 'data-current' : '' }}>
            <summary class="nav-link nav-parent {{ request()->routeIs('admin.blog.*') ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 5h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z"/>
                    <path d="M8 10h8M8 14h5"/>
                </svg>
                <span class="nav-text">وبلاگ</span>
                <svg class="nav-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 9l6 6 6-6"/>
                </svg>
            </summary>
            <div class="nav-submenu" data-title="وبلاگ">
                <a href="{{ route('admin.blog.index') }}" class="{{ request()->routeIs('admin.blog.index') ? 'is-active' : '' }}"><span>همه نوشته‌ها</span></a>
                <a href="{{ route('admin.blog.create') }}" class="{{ request()->routeIs('admin.blog.create') ? 'is-active' : '' }}"><span>نوشته جدید</span></a>
                <a href="{{ route('admin.blog.categories') }}" class="{{ request()->routeIs('admin.blog.categories') ? 'is-active' : '' }}"><span>دسته‌بندی‌ها</span></a>
                <a href="{{ route('admin.blog.comments') }}" class="{{ request()->routeIs('admin.blog.comments') ? 'is-active' : '' }}"><span>دیدگاه‌ها</span></a>
            </div>
        </details>

        <a href="{{ route('admin.menus') }}" class="nav-link {{ request()->routeIs('admin.menus') ? 'is-active' : '' }}" title="منوی سایت">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 6h16M4 12h16M4 18h10"/>
            </svg>
            <span class="nav-text">منوی سایت</span>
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
        <a href="{{ route('admin.tickets.index') }}" class="nav-link {{ request()->routeIs('admin.tickets.*') ? 'is-active' : '' }}" title="تیکت‌های پشتیبانی">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                <path d="M8 9h8M8 13h5"/>
            </svg>
            <span class="nav-text">تیکت‌های پشتیبانی</span>
            <span class="nav-badge">۲</span>
        </a>

                <span class="nav-label">فروش و بازاریابی</span>
                <a href="{{ route('admin.reports') }}" class="nav-link {{ request()->routeIs('admin.reports') ? 'is-active' : '' }}" title="گزارش فروش">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg>
                    <span class="nav-text">گزارش فروش</span>
                </a>
                <a href="{{ route('admin.profits') }}" class="nav-link {{ request()->routeIs('admin.profits') ? 'is-active' : '' }}" title="گزارش سود">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18M6 8l6-5 6 5M6 13l6-5 6 5"/></svg>
                    <span class="nav-text">گزارش سود</span>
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
        <span class="nav-label">امکانات</span>
        <a href="{{ route('admin.payment-methods') }}" class="nav-link {{ request()->routeIs('admin.payment-methods') ? 'is-active' : '' }}" title="روش‌های پرداخت">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 5h18v14H3zM3 10h18M7 15h4"/></svg>
            <span class="nav-text">روش‌های پرداخت</span>
        </a>
        <a href="{{ route('admin.suppliers') }}" class="nav-link {{ request()->routeIs('admin.suppliers') ? 'is-active' : '' }}" title="تأمین‌کنندگان">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 6h12v11H2zM14 10h4l3 3v4h-7M6 17a2 2 0 1 0 .01 0M17 17a2 2 0 1 0 .01 0"/></svg>
            <span class="nav-text">تأمین‌کنندگان</span>
        </a>
        <a href="{{ route('admin.notifications') }}" class="nav-link {{ request()->routeIs('admin.notifications') ? 'is-active' : '' }}" title="ارسال اعلان">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 11v3l12 5V6zM15 9a4 4 0 0 1 0 7M6 15v5h4v-3"/></svg>
            <span class="nav-text">ارسال اعلان</span>
        </a>
        <a href="{{ route('admin.returns') }}" class="nav-link {{ request()->routeIs('admin.returns') ? 'is-active' : '' }}" title="مدیریت مرجوعی‌ها">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 7L4 12l5 5M4 12h11a5 5 0 0 0 0-10h-2"/></svg>
            <span class="nav-text">مدیریت مرجوعی‌ها</span>
        </a>
        <a href="{{ route('admin.invoices') }}" class="nav-link {{ request()->routeIs('admin.invoices') ? 'is-active' : '' }}" title="فاکتورها">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6"/></svg>
            <span class="nav-text">فاکتورها</span>
        </a>
        <a href="{{ route('admin.inventory') }}" class="nav-link {{ request()->routeIs('admin.inventory') ? 'is-active' : '' }}" title="موجودی انبار">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16v5H4zM6 9v11h12V9M10 13h4"/></svg>
            <span class="nav-text">موجودی انبار</span>
        </a>
        <a href="{{ route('admin.warranty.index') }}" class="nav-link {{ request()->routeIs('admin.warranty.*') ? 'is-active' : '' }}" title="درخواست‌های گارانتی">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6zM9 12l2 2 4-4"/></svg>
            <span class="nav-text">درخواست‌های گارانتی</span>
        </a>
        <a href="{{ route('admin.stock-alerts.index') }}" class="nav-link {{ request()->routeIs('admin.stock-alerts.*') ? 'is-active' : '' }}" title="لیست انتظار موجودی">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 9a6 6 0 0 1 12 0c0 6 2 7 2 8H4c0-1 2-2 2-8M10 21h4"/></svg>
            <span class="nav-text">لیست انتظار موجودی</span>
        </a>
        <a href="{{ route('admin.rewards.index') }}" class="nav-link {{ request()->routeIs('admin.rewards.*') ? 'is-active' : '' }}" title="باشگاه مشتریان">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.2 1.1 6.1L12 16.8l-5.4 2.9 1.1-6.1-4.5-4.2 6.1-.8z"/></svg>
            <span class="nav-text">باشگاه مشتریان</span>
        </a>
        <a href="{{ route('admin.faq.index') }}" class="nav-link {{ request()->routeIs('admin.faq.*') ? 'is-active' : '' }}" title="مدیریت سوالات متداول">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 9a3 3 0 1 1 4 3c-1 .5-1 1-1 2M12 18h.01M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20"/></svg>
            <span class="nav-text">مدیریت سوالات متداول</span>
        </a>
    </nav>

    {{-- Bottom block: general links and signed-in admin --}}
    @php
        $adminUser = auth()->user();
        $adminName = data_get($adminUser, 'name') ?: 'مدیر سایت';
        $adminAvatar = data_get($adminUser, 'avatar'); // Path inside the public storage disk
    @endphp
    <div class="sidebar-bottom">
        {{-- General links: closed by default, slides up when the arrow is clicked --}}
        <input type="checkbox" class="nav-check" id="linksCheck" aria-label="لینک‌های بیشتر">
        <div class="sidebar-links" id="sidebarLinks">
            <div class="sidebar-links-clip">
                <div class="sidebar-links-list">
                <a href="{{ route('admin.sitemap') }}" class="nav-link {{ request()->routeIs('admin.sitemap') ? 'is-active' : '' }}" title="نقشه سایت">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 20l-5 2V6l5-2 6 2 5-2v16l-5 2-6-2z"/>
                        <path d="M9 4v16M15 6v16"/>
                    </svg>
                    <span class="nav-text">نقشه سایت</span>
                </a>
                <a href="{{ route('admin.logs') }}" class="nav-link {{ request()->routeIs('admin.logs') ? 'is-active' : '' }}" title="لاگ‌های سیستم">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16v16H4z"/>
                        <path d="M8 9l2 2-2 2M12 13h4"/>
                    </svg>
                    <span class="nav-text">لاگ‌های سیستم</span>
                </a>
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
                </div>
            </div>
        </div>

        {{-- Arrow button: opens / closes the links above (dot-highlight if current page is inside) --}}
        <label for="linksCheck" class="links-toggle {{ request()->routeIs('admin.sitemap', 'admin.logs', 'admin.settings') ? 'has-active' : '' }}" title="لینک‌های بیشتر">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 15l6-6 6 6"/>
            </svg>
        </label>

        {{-- Profile box: account link on the right, logout icon on the left --}}
        <div class="sidebar-profile">
            <a href="{{ route('admin.profile') }}" class="profile-link" title="{{ $adminName }}">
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
            <a href="{{ route('admin.login') }}" class="profile-logout" title="خروج از حساب">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 21h4a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2h-4"/>
                    <path d="M8 17l-5-5 5-5"/>
                    <path d="M3 12h12"/>
                </svg>
            </a>
        </div>
    </div>
</aside>
