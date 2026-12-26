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

        <details class="nav-item has-submenu" name="sidebarMenu" {{ request()->routeIs('panel.orders.*') ? 'data-current' : '' }}>
            <summary class="nav-link nav-parent {{ request()->routeIs('panel.orders.*') ? 'is-active' : '' }}">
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
            <div class="nav-submenu" data-title="سفارش‌های من">
                <a href="{{ route('panel.orders.index') }}" class="{{ request()->routeIs('panel.orders.index') ? 'is-active' : '' }}"><span>همه سفارش‌ها</span></a>
                <a href="{{ route('panel.orders.shipping') }}" class="{{ request()->routeIs('panel.orders.shipping') ? 'is-active' : '' }}"><span>در حال ارسال</span></a>
                <a href="{{ route('panel.orders.delivered') }}" class="{{ request()->routeIs('panel.orders.delivered') ? 'is-active' : '' }}"><span>تحویل شده</span></a>
            </div>
        </details>

        <a href="{{ route('panel.cart') }}" class="nav-link {{ request()->routeIs('panel.cart') ? 'is-active' : '' }}" title="سبد خرید">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 4h2l2.4 11a2 2 0 0 0 2 1.6h8.2a2 2 0 0 0 2-1.5L21 8H6"/>
                <circle cx="10" cy="20" r="1.4"/>
                <circle cx="17" cy="20" r="1.4"/>
            </svg>
            <span class="nav-text">سبد خرید</span>
            <span class="nav-badge">۳</span>
        </a>

        <a href="{{ route('panel.favorites') }}" class="nav-link {{ request()->routeIs('panel.favorites') ? 'is-active' : '' }}" title="علاقه‌مندی‌ها">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21.2l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.8z"/>
            </svg>
            <span class="nav-text">علاقه‌مندی‌ها</span>
        </a>
        <a href="{{ route('panel.tickets.index') }}" class="nav-link {{ request()->routeIs('panel.tickets.*') ? 'is-active' : '' }}" title="تیکت‌های پشتیبانی">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                <path d="M8 9h8M8 13h5"/>
            </svg>
            <span class="nav-text">تیکت‌های پشتیبانی</span>
            <span class="nav-badge">۱</span>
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
                <a href="{{ route('panel.discounts') }}" class="nav-link {{ request()->routeIs('panel.discounts') ? 'is-active' : '' }}" title="کدهای تخفیف من">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 18L18 6"/><circle cx="7" cy="7" r="2"/><circle cx="17" cy="17" r="2"/></svg>
                    <span class="nav-text">کدهای تخفیف من</span>
                </a>
                <a href="{{ route('panel.returns') }}" class="nav-link {{ request()->routeIs('panel.returns') ? 'is-active' : '' }}" title="مرجوعی و گارانتی">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 7L4 12l5 5M4 12h11a5 5 0 0 0 0-10h-2"/></svg>
                    <span class="nav-text">مرجوعی و گارانتی</span>
                </a>
                <a href="{{ route('panel.reviews') }}" class="nav-link {{ request()->routeIs('panel.reviews') ? 'is-active' : '' }}" title="نظرات من">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l3 6 6 1-4 4 1 7-6-3-6 3 1-7-4-4 6-1z"/></svg>
                    <span class="nav-text">نظرات من</span>
                </a>
                <a href="{{ route('panel.notifications') }}" class="nav-link {{ request()->routeIs('panel.notifications') ? 'is-active' : '' }}" title="اعلان‌ها">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11v3l12 5V6zM15 9a4 4 0 0 1 0 7M6 15v5h4v-3"/></svg>
                    <span class="nav-text">اعلان‌ها</span>
                </a>
        <span class="nav-label">امکانات</span>
        <a href="{{ route('panel.preferences') }}" class="nav-link {{ request()->routeIs('panel.preferences') ? 'is-active' : '' }}" title="تنظیمات اعلان‌ها">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h10M18 7h2M4 17h2M10 17h10M16 4v6M8 14v6"/></svg>
            <span class="nav-text">تنظیمات اعلان‌ها</span>
        </a>
        <a href="{{ route('panel.questions') }}" class="nav-link {{ request()->routeIs('panel.questions') ? 'is-active' : '' }}" title="پرسش‌های من">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16v12H9l-5 4zM9 10h.01M12 10h.01M15 10h.01"/></svg>
            <span class="nav-text">پرسش‌های من</span>
        </a>
        <a href="{{ route('panel.gift-cards') }}" class="nav-link {{ request()->routeIs('panel.gift-cards') ? 'is-active' : '' }}" title="کارت هدیه">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 10h18v11H3zM3 7h18v3H3zM12 7v14M12 7C8 7 6 3 9 3s3 4 3 4 0-4 3-4 1 4-3 4"/></svg>
            <span class="nav-text">کارت هدیه</span>
        </a>
        <a href="{{ route('panel.transactions') }}" class="nav-link {{ request()->routeIs('panel.transactions') ? 'is-active' : '' }}" title="تراکنش‌های من">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 8h15l-4-4M20 16H5l4 4"/></svg>
            <span class="nav-text">تراکنش‌های من</span>
        </a>
        <a href="{{ route('panel.invoices') }}" class="nav-link {{ request()->routeIs('panel.invoices') ? 'is-active' : '' }}" title="فاکتورها">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6"/></svg>
            <span class="nav-text">فاکتورها</span>
        </a>
        <a href="{{ route('panel.tracking') }}" class="nav-link {{ request()->routeIs('panel.tracking') ? 'is-active' : '' }}" title="پیگیری مرسوله">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s-7-6-7-11a7 7 0 0 1 14 0c0 5-7 11-7 11zM12 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4"/></svg>
            <span class="nav-text">پیگیری مرسوله</span>
        </a>
        <a href="{{ route('panel.warranty.index') }}" class="nav-link {{ request()->routeIs('panel.warranty.*') ? 'is-active' : '' }}" title="گارانتی من">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6zM9 12l2 2 4-4"/></svg>
            <span class="nav-text">گارانتی من</span>
        </a>
        <a href="{{ route('panel.stock-alerts.index') }}" class="nav-link {{ request()->routeIs('panel.stock-alerts.*') ? 'is-active' : '' }}" title="خبرم کن">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 9a6 6 0 0 1 12 0c0 6 2 7 2 8H4c0-1 2-2 2-8M10 21h4"/></svg>
            <span class="nav-text">خبرم کن</span>
        </a>
        <a href="{{ route('panel.rewards.index') }}" class="nav-link {{ request()->routeIs('panel.rewards.*') ? 'is-active' : '' }}" title="امتیازهای من">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.2 1.1 6.1L12 16.8l-5.4 2.9 1.1-6.1-4.5-4.2 6.1-.8z"/></svg>
            <span class="nav-text">امتیازهای من</span>
        </a>
        <a href="{{ route('panel.faq.index') }}" class="nav-link {{ request()->routeIs('panel.faq.*') ? 'is-active' : '' }}" title="سوالات متداول">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 9a3 3 0 1 1 4 3c-1 .5-1 1-1 2M12 18h.01M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20"/></svg>
            <span class="nav-text">سوالات متداول</span>
        </a>
    </nav>

    {{-- Bottom block: general links and signed-in user --}}
    @php
        $panelUser = auth()->user();
        $userName = data_get($panelUser, 'name') ?: 'کاربر';
        $userAvatar = data_get($panelUser, 'avatar'); // Path inside the public storage disk
    @endphp
    <div class="sidebar-bottom">
        {{-- General links: closed by default, slides up when the arrow is clicked --}}
        <input type="checkbox" class="nav-check" id="linksCheck" aria-label="لینک‌های بیشتر">
        <div class="sidebar-links" id="sidebarLinks">
            <div class="sidebar-links-clip">
                <div class="sidebar-links-list">
                <a href="{{ route('panel.profile') }}" class="nav-link {{ request()->routeIs('panel.profile') ? 'is-active' : '' }}" title="ویرایش حساب">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    <span class="nav-text">ویرایش حساب</span>
                </a>
                <a href="{{ route('admin.dashboard') }}" class="nav-link" title="پنل مدیریت">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3l7 3v5c0 4.5-2.8 8.2-7 10-4.2-1.8-7-5.5-7-10V6l7-3z"/>
                        <path d="M9.5 12l1.8 1.8 3.4-3.6"/>
                    </svg>
                    <span class="nav-text">پنل مدیریت</span>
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
        <label for="linksCheck" class="links-toggle {{ request()->routeIs('panel.profile') ? 'has-active' : '' }}" title="لینک‌های بیشتر">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 15l6-6 6 6"/>
            </svg>
        </label>

        {{-- Profile box: account link on the right, logout icon on the left --}}
        <div class="sidebar-profile">
            <a href="{{ route('panel.profile') }}" class="profile-link" title="{{ $userName }}">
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
            <a href="{{ route('panel.login') }}" class="profile-logout" title="خروج از حساب">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 21h4a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2h-4"/>
                    <path d="M8 17l-5-5 5-5"/>
                    <path d="M3 12h12"/>
                </svg>
            </a>
        </div>
    </div>
</aside>
