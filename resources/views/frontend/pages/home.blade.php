@extends('frontend.layouts.app')

@section('title', 'فروشگاه آنلاین | پنل مدیریت و پنل کاربری')

@section('content')
    {{-- Hero --}}
    <section class="hero" id="home">
        <div class="container hero-grid">
            <div class="hero-content">
                <span class="hero-badge">
                    <span class="pulse"></span>
                    ظاهر آماده · بدون کد اضافه PHP
                </span>
                <h1 class="hero-title">
                    فروشگاه شما، با <span>پنلی مرتب و حرفه‌ای</span>
                </h1>
                <p class="hero-text">
                    دو پنل جدا برای مدیریت و کاربران: سایدبار سمت راست، کاملاً رسپانسیو و با
                    فایل‌های CSS و JS جدا برای هر صفحه. فقط ظاهر آماده است تا خودتان به بک‌اند وصل کنید.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('admin.login') }}" class="btn btn-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3l7 3v5c0 4.5-2.8 8.2-7 10-4.2-1.8-7-5.5-7-10V6l7-3z"/>
                            <path d="M9.5 12l1.8 1.8 3.4-3.6"/>
                        </svg>
                        ورود به پنل مدیریت
                    </a>
                    <a href="{{ route('panel.login') }}" class="btn btn-sky">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        ورود به پنل کاربری
                    </a>
                </div>

                <div class="hero-links">
                    <a href="{{ route('admin.register') }}">
                        ثبت‌نام مدیر
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 18l-6-6 6-6"/>
                        </svg>
                    </a>
                    <a href="{{ route('panel.register') }}" class="sky">
                        ثبت‌نام کاربر
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 18l-6-6 6-6"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- CSS mock of a panel --}}
            <div class="hero-visual" aria-hidden="true">
                <div class="mock-window">
                    <span class="mock-dots"><span></span><span></span><span></span></span>
                    <div class="mock-sidebar">
                        <i></i>
                        <i></i>
                        <i></i>
                        <i></i>
                        <i></i>
                    </div>
                    <div class="mock-main">
                        <div class="mock-cards">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <div class="mock-chart">
                            <i></i>
                            <i></i>
                            <i></i>
                            <i></i>
                            <i></i>
                            <i></i>
                            <i></i>
                        </div>
                        <div class="mock-lines">
                            <i></i>
                            <i></i>
                            <i></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="section" id="features">
        <div class="container">
            <div class="section-head">
                <span>چرا این ساختار؟</span>
                <h2>همه‌چیز مرتب، جدا و قابل فهم</h2>
                <p>هر صفحه فایل CSS و JS مخصوص خودش را دارد و هیچ استایلی داخل فایل blade نوشته نشده است.</p>
            </div>

            <div class="features-grid">
                <article class="feature-card">
                    <span class="feature-icon indigo">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3l7 3v5c0 4.5-2.8 8.2-7 10-4.2-1.8-7-5.5-7-10V6l7-3z"/>
                            <path d="M9.5 12l1.8 1.8 3.4-3.6"/>
                        </svg>
                    </span>
                    <h3>پنل مدیریت جدا</h3>
                    <p>داشبورد، بخش کانتکت، ورود و ثبت‌نام و ورود با موبایل؛ همگی با فایل‌های مستقل.</p>
                </article>

                <article class="feature-card">
                    <span class="feature-icon sky">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </span>
                    <h3>پنل کاربری جدا</h3>
                    <p>ورود، ثبت‌نام، ثبت‌نام با موبایل، صفحه کد و داشبورد کاربری با تم روشن و مرتب.</p>
                </article>

                <article class="feature-card">
                    <span class="feature-icon green">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="6" y="2" width="12" height="20" rx="2.5"/>
                            <rect x="9" y="5" width="6" height="10" rx="1"/>
                            <path d="M11 18h2"/>
                        </svg>
                    </span>
                    <h3>کاملاً رسپانسیو</h3>
                    <p>سایدبار هر دو پنل سمت راست است و در موبایل به منوی کشویی از سمت راست تبدیل می‌شود.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- Panels links --}}
    <section class="section" id="panels">
        <div class="container">
            <div class="section-head">
                <span>آدرس‌ها</span>
                <h2>ورود سریع به صفحات</h2>
                <p>روی هر لینک کلیک کنید تا ظاهر آن صفحه را ببینید.</p>
            </div>

            <div class="panels-grid">
                <article class="panel-card">
                    <div class="panel-card-head">
                        <span class="panel-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3l7 3v5c0 4.5-2.8 8.2-7 10-4.2-1.8-7-5.5-7-10V6l7-3z"/>
                                <path d="M9.5 12l1.8 1.8 3.4-3.6"/>
                            </svg>
                        </span>
                        <div>
                            <h3>پنل مدیریت</h3>
                            <small>مسیرها زیر /admin</small>
                        </div>
                    </div>
                    <p>سایدبار تیره سمت راست، داشبورد مدیریت و جای خالی بخش کانتکت برای اتصال بعدی.</p>

                    <ul class="panel-pages">
                        <li><a href="{{ route('admin.dashboard') }}">داشبورد مدیریت</a></li>
                        <li><a href="{{ route('admin.contacts') }}">پیام‌های تماس</a></li>
                        <li><a href="{{ route('admin.login') }}">ورود مدیر</a></li>
                        <li><a href="{{ route('admin.register') }}">ثبت‌نام مدیر</a></li>
                        <li><a href="{{ route('admin.login.mobile') }}">ورود با موبایل</a></li>
                        <li><a href="{{ route('admin.login.code') }}">کد تأیید</a></li>
                        <li><a href="{{ route('admin.users.index') }}">لیست کاربران</a></li>
                        <li><a href="{{ route('admin.users.create') }}">افزودن کاربر</a></li>
                        <li><a href="{{ route('admin.users.roles') }}">دسترسی‌ها</a></li>
                        <li><a href="{{ route('admin.products.index') }}">همه محصولات</a></li>
                        <li><a href="{{ route('admin.products.create') }}">افزودن محصول</a></li>
                        <li><a href="{{ route('admin.products.categories') }}">دسته‌بندی‌ها</a></li>
                        <li><a href="{{ route('admin.products.comments') }}">نظرات محصولات</a></li>
                        <li><a href="{{ route('admin.orders.index') }}">همه سفارش‌ها</a></li>
                        <li><a href="{{ route('admin.orders.create') }}">ثبت سفارش / فاکتور</a></li>
                        <li><a href="{{ route('admin.blog.index') }}">همه نوشته‌ها</a></li>
                        <li><a href="{{ route('admin.blog.create') }}">نوشته جدید</a></li>
                        <li><a href="{{ route('admin.blog.categories') }}">دسته‌بندی‌ها</a></li>
                        <li><a href="{{ route('admin.blog.comments') }}">دیدگاه‌ها</a></li>
                        <li><a href="{{ route('admin.menus') }}">منوی سایت</a></li>
                        <li><a href="{{ route('admin.tickets.index') }}">تیکت‌های پشتیبانی</a></li>
                        <li><a href="{{ route('admin.reports') }}">گزارش فروش</a></li>
                        <li><a href="{{ route('admin.profits') }}">گزارش سود</a></li>
                        <li><a href="{{ route('admin.discounts') }}">کدهای تخفیف</a></li>
                        <li><a href="{{ route('admin.banners') }}">بنرها</a></li>
                        <li><a href="{{ route('admin.shipping') }}">روش‌های ارسال</a></li>
                        <li><a href="{{ route('admin.invoices') }}">فاکتورها</a></li>
                        <li><a href="{{ route('admin.inventory') }}">موجودی انبار</a></li>
                        <li><a href="{{ route('admin.warranty.index') }}">درخواست‌های گارانتی</a></li>
                        <li><a href="{{ route('admin.stock-alerts.index') }}">لیست انتظار موجودی</a></li>
                        <li><a href="{{ route('admin.rewards.index') }}">باشگاه مشتریان</a></li>
                        <li><a href="{{ route('admin.faq.index') }}">مدیریت سوالات متداول</a></li>
                        <li><a href="{{ route('admin.sitemap') }}">نقشه سایت</a></li>
                        <li><a href="{{ route('admin.logs') }}">لاگ‌های سیستم</a></li>
                        <li><a href="{{ route('admin.settings') }}">تنظیمات</a></li>
                        <li><a href="{{ route('admin.returns') }}">مدیریت مرجوعی‌ها</a></li>
                        <li><a href="{{ route('admin.notifications') }}">ارسال اعلان</a></li>
                        <li><a href="{{ route('admin.suppliers') }}">تأمین‌کنندگان</a></li>
                        <li><a href="{{ route('admin.payment-methods') }}">روش‌های پرداخت</a></li>
                    </ul>

                    <div class="panel-card-actions">
                        <a href="{{ route('admin.login') }}" class="btn btn-primary btn-sm">ورود به پنل مدیریت</a>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-sm">دیدن داشبورد</a>
                    </div>
                </article>

                <article class="panel-card users">
                    <div class="panel-card-head">
                        <span class="panel-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </span>
                        <div>
                            <h3>پنل کاربری</h3>
                            <small>مسیرها زیر /panel</small>
                        </div>
                    </div>
                    <p>سایدبار روشن سمت راست، داشبورد کاربری و همه صفحه‌های ورود و ثبت‌نام با موبایل.</p>

                    <ul class="panel-pages">
                        <li><a href="{{ route('panel.dashboard') }}">داشبورد کاربری</a></li>
                        <li><a href="{{ route('panel.login') }}">ورود کاربر</a></li>
                        <li><a href="{{ route('panel.register') }}">ثبت‌نام کاربر</a></li>
                        <li><a href="{{ route('panel.login.mobile') }}">ورود با موبایل</a></li>
                        <li><a href="{{ route('panel.register.mobile') }}">ثبت‌نام با موبایل</a></li>
                        <li><a href="{{ route('panel.login.code') }}">کد ورود</a></li>
                        <li><a href="{{ route('panel.register.code') }}">کد ثبت‌نام</a></li>
                        <li><a href="{{ route('panel.orders.index') }}">همه سفارش‌ها</a></li>
                        <li><a href="{{ route('panel.orders.shipping') }}">در حال ارسال</a></li>
                        <li><a href="{{ route('panel.orders.delivered') }}">تحویل شده</a></li>
                        <li><a href="{{ route('panel.cart') }}">سبد خرید</a></li>
                        <li><a href="{{ route('panel.favorites') }}">علاقه‌مندی‌ها</a></li>
                        <li><a href="{{ route('panel.tickets.index') }}">تیکت‌های پشتیبانی</a></li>
                        <li><a href="{{ route('panel.addresses') }}">آدرس‌های من</a></li>
                        <li><a href="{{ route('panel.wallet') }}">کیف پول</a></li>
                        <li><a href="{{ route('panel.discounts') }}">کدهای تخفیف من</a></li>
                        <li><a href="{{ route('panel.returns') }}">مرجوعی و گارانتی</a></li>
                        <li><a href="{{ route('panel.reviews') }}">نظرات من</a></li>
                        <li><a href="{{ route('panel.notifications') }}">اعلان‌ها</a></li>
                        <li><a href="{{ route('panel.invoices') }}">فاکتورها</a></li>
                        <li><a href="{{ route('panel.tracking') }}">پیگیری مرسوله</a></li>
                        <li><a href="{{ route('panel.warranty.index') }}">گارانتی من</a></li>
                        <li><a href="{{ route('panel.stock-alerts.index') }}">خبرم کن</a></li>
                        <li><a href="{{ route('panel.rewards.index') }}">امتیازهای من</a></li>
                        <li><a href="{{ route('panel.faq.index') }}">سوالات متداول</a></li>
                        <li><a href="{{ route('panel.profile') }}">ویرایش حساب</a></li>
                        <li><a href="{{ route('panel.transactions') }}">تراکنش‌های من</a></li>
                        <li><a href="{{ route('panel.gift-cards') }}">کارت هدیه</a></li>
                        <li><a href="{{ route('panel.questions') }}">پرسش‌های من</a></li>
                        <li><a href="{{ route('panel.preferences') }}">تنظیمات اعلان‌ها</a></li>
                    </ul>

                    <div class="panel-card-actions">
                        <a href="{{ route('panel.login') }}" class="btn btn-sky btn-sm">ورود به پنل کاربری</a>
                        <a href="{{ route('panel.dashboard') }}" class="btn btn-outline btn-sm">دیدن داشبورد</a>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('assets_front_end/js/home.js') }}" defer></script>
@endpush
