# رابط کاربری دوپنل Laravel

[English](README.md) | [فارسی](README.fa.md)

یک کیت رابط کاربری Laravel با دو پنل جدا (مدیریت و کاربران)، رابط فارسی و راست‌به‌چپ (RTL) و فایل‌های CSS/JS جدا برای هر صفحه.

## نمای کلی

- **صفحه اصلی** (`/`): صفحه فروشگاه با بخش معرفی، کارت‌های ویژگی و لینک‌های سریع هر دو پنل.
- **پنل مدیریت** (`/admin`): داشبورد، کاربران و نقش‌ها، محصولات و دسته‌بندی‌ها، سفارش‌ها، پیام‌های تماس، گزارش‌ها، کدهای تخفیف، بنرها، روش‌های ارسال، تنظیمات و صفحات ورود و ثبت‌نام.
- **پنل کاربری** (`/panel`): داشبورد، سفارش‌ها، علاقه‌مندی‌ها، آدرس‌ها، کیف پول، نظرات، اعلان‌ها، پیام‌ها، پروفایل و صفحات ورود و ثبت‌نام.
- **راه‌انداز نصب** (`/setup`): راهنمای نصب اولیه در چهار مرحله.

## ویژگی‌ها

- رابط فارسی با چیدمان کامل راست‌به‌چپ.
- طراحی واکنش‌گرا: سایدبار در موبایل به منوی کشویی تبدیل می‌شود.
- چیدمان جدا برای پنل مدیریت، پنل کاربری و صفحه اصلی.
- داشبوردهای آماده با کارت‌های آماری، پانل‌های وضعیت، جدول‌ها و حالت‌های خالی.
- صفحات کامل ورود و ثبت‌نام برای هر دو پنل: ورود، ثبت‌نام، ورود با موبایل و تأیید کد.
- فایل‌های CSS و JS جدا برای هر صفحه یا کامپوننت، برای توسعه و تغییر ظاهر به‌سادگی.
- ویوهای ایستا با داده نمونه، آماده اتصال به بک‌اند.
- ظاهر تمیز و مدرن با کارت‌های گرد و رنگ‌های شاخص.

## اسکرین‌شات‌ها

### صفحه اصلی

![صفحه اصلی](screenshots/home-page.png)

### پنل مدیریت

| داشبورد مدیریت | راه‌انداز نصب |
|---|---|
| ![داشبورد مدیریت](screenshots/admin-dashboard.png) | ![راه‌انداز نصب](screenshots/installer-wizard.png) |

### پنل کاربری

| داشبورد کاربری | داشبورد در موبایل |
|---|---|
| ![داشبورد کاربری](screenshots/panel-dashboard.png) | ![داشبورد کاربری در موبایل](screenshots/panel-dashboard-mobile.png) |

| ویرایش حساب | ورود | ورود با موبایل |
|---|---|---|
| ![ویرایش حساب](screenshots/panel-account.png) | ![ورود کاربر](screenshots/panel-login.png) | ![ورود با موبایل](screenshots/panel-mobile-login.png) |

| ثبت‌نام | تأیید کد |
|---|---|
| ![ثبت‌نام کاربر](screenshots/panel-register.png) | ![تأیید کد](screenshots/panel-code-verify.png) |

## مسیرها

### صفحه اصلی

- صفحه فرود: `/` (`home`)
- راه‌انداز نصب: `/setup` (`setup`)

### پنل مدیریت (`/admin`)

| صفحه | آدرس | نام مسیر |
|---|---|---|
| داشبورد | `/admin` | `admin.dashboard` |
| کاربران | `/admin/users` | `admin.users.index` |
| کاربر جدید | `/admin/users/create` | `admin.users.create` |
| نقش‌ها | `/admin/users/roles` | `admin.users.roles` |
| محصولات | `/admin/products` | `admin.products.index` |
| محصول جدید | `/admin/products/create` | `admin.products.create` |
| دسته‌بندی‌ها | `/admin/products/categories` | `admin.products.categories` |
| سفارش‌ها | `/admin/orders` | `admin.orders.index` |
| پیام‌های تماس | `/admin/contacts` | `admin.contacts` |
| گزارش‌ها | `/admin/reports` | `admin.reports` |
| کدهای تخفیف | `/admin/discounts` | `admin.discounts` |
| بنرها | `/admin/banners` | `admin.banners` |
| روش‌های ارسال | `/admin/shipping` | `admin.shipping` |
| تنظیمات | `/admin/settings` | `admin.settings` |
| ورود | `/admin/login` | `admin.login` |
| ثبت‌نام | `/admin/register` | `admin.register` |
| ورود با موبایل | `/admin/login/mobile` | `admin.login.mobile` |
| تأیید کد | `/admin/login/code` | `admin.login.code` |

### پنل کاربری (`/panel`)

| صفحه | آدرس | نام مسیر |
|---|---|---|
| داشبورد | `/panel` | `panel.dashboard` |
| سفارش‌ها | `/panel/orders` | `panel.orders.index` |
| سفارش‌های در حال ارسال | `/panel/orders/shipping` | `panel.orders.shipping` |
| سفارش‌های تحویل‌شده | `/panel/orders/delivered` | `panel.orders.delivered` |
| علاقه‌مندی‌ها | `/panel/favorites` | `panel.favorites` |
| آدرس‌ها | `/panel/addresses` | `panel.addresses` |
| کیف پول | `/panel/wallet` | `panel.wallet` |
| نظرات | `/panel/reviews` | `panel.reviews` |
| اعلان‌ها | `/panel/notifications` | `panel.notifications` |
| پیام‌ها | `/panel/messages` | `panel.messages` |
| پروفایل | `/panel/profile` | `panel.profile` |
| ورود | `/panel/login` | `panel.login` |
| ثبت‌نام | `/panel/register` | `panel.register` |
| ورود با موبایل | `/panel/login/mobile` | `panel.login.mobile` |
| ثبت‌نام با موبایل | `/panel/register/mobile` | `panel.register.mobile` |
| کد ورود | `/panel/login/code` | `panel.login.code` |
| کد ثبت‌نام | `/panel/register/code` | `panel.register.code` |

## ساختار پروژه

```
routes/web.php                        همه مسیرهای پنل‌ها و صفحه اصلی
resources/views/frontend/             ویوهای صفحه اصلی
resources/views/admin/                ویوهای پنل مدیریت (داشبورد، کاربران، محصولات، سفارش‌ها، ورود، ...)
resources/views/panel/                ویوهای پنل کاربری (داشبورد، سفارش‌ها، پروفایل، ورود، ...)
public/assets_back_end/assets_panel_admin/   فایل‌های CSS، JS، فونت و تصاویر پنل مدیریت
public/assets_back_end/assets_panel_users/   فایل‌های CSS، JS، فونت و تصاویر پنل کاربری
public/assets_front_end/              فایل‌های CSS، JS و فونت صفحه اصلی
screenshots/                          اسکرین‌شات‌های README
```

## شروع کار

۱. یک پروژه Laravel جدید بسازید (یا از پروژه خودتان استفاده کنید).
۲. پوشه `resources/views`، فایل `routes/web.php` و پوشه‌های `public/assets_back_end` و `public/assets_front_end` را داخل آن کپی کنید.
۳. دستور `php artisan serve` را اجرا کنید و `http://localhost:8000` را باز کنید.

هیچ مرحله بیلد لازم نیست: همه استایل‌ها و اسکریپت‌ها فایل‌های ساده CSS و JS هستند.

## مجوز

مجوز MIT
