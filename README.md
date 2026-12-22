# Laravel Dual Panel UI

[English](README.md) | [فارسی](README.fa.md)

A Laravel UI kit with two separate panels (admin and user), a Persian (Farsi) RTL interface, and modular CSS/JS for every page.

## Overview

- **Landing page** (`/`): store front page with hero, feature cards, and quick links to both panels.
- **Admin panel** (`/admin`): dashboard, users and roles, products and categories, orders, contacts, reports, discounts, banners, shipping, settings, and authentication pages.
- **User panel** (`/panel`): dashboard, orders, favorites, addresses, wallet, reviews, notifications, messages, profile, and authentication pages.
- **Setup wizard** (`/setup`): first-time installation guide in four steps.

## Features

- Persian interface with full RTL layout.
- Responsive design: sidebars turn into drawers on mobile.
- Independent layouts for the admin panel, the user panel, and the front-end.
- Ready-made dashboard pages with KPI cards, status panels, tables, and empty states.
- Complete auth screens for both panels: login, register, mobile login, and code verification.
- Separate CSS and JS files for each page/component, easy to extend or restyle.
- Static views with placeholder data, ready to connect to a backend.
- Clean, modern look with rounded cards and accent colors.

## Screenshots

### Landing page

![Home page](screenshots/home-page.png)

### Admin panel

| Admin dashboard | Setup wizard |
|---|---|
| ![Admin dashboard](screenshots/admin-dashboard.png) | ![Setup wizard](screenshots/installer-wizard.png) |

### User panel

| User dashboard | Dashboard on mobile |
|---|---|
| ![User dashboard](screenshots/panel-dashboard.png) | ![User dashboard on mobile](screenshots/panel-dashboard-mobile.png) |

| Account settings | Login | Mobile login |
|---|---|---|
| ![Account settings](screenshots/panel-account.png) | ![User login](screenshots/panel-login.png) | ![Mobile login](screenshots/panel-mobile-login.png) |

| Register | Verification code |
|---|---|
| ![User registration](screenshots/panel-register.png) | ![Verification code](screenshots/panel-code-verify.png) |

## Routes

### Front-end

- Landing page: `/` (`home`)
- Setup wizard: `/setup` (`setup`)

### Admin panel (`/admin`)

| Page | URI | Route name |
|---|---|---|
| Dashboard | `/admin` | `admin.dashboard` |
| Users | `/admin/users` | `admin.users.index` |
| New user | `/admin/users/create` | `admin.users.create` |
| Roles | `/admin/users/roles` | `admin.users.roles` |
| Products | `/admin/products` | `admin.products.index` |
| New product | `/admin/products/create` | `admin.products.create` |
| Categories | `/admin/products/categories` | `admin.products.categories` |
| Orders | `/admin/orders` | `admin.orders.index` |
| Contacts | `/admin/contacts` | `admin.contacts` |
| Reports | `/admin/reports` | `admin.reports` |
| Discounts | `/admin/discounts` | `admin.discounts` |
| Banners | `/admin/banners` | `admin.banners` |
| Shipping | `/admin/shipping` | `admin.shipping` |
| Settings | `/admin/settings` | `admin.settings` |
| Login | `/admin/login` | `admin.login` |
| Register | `/admin/register` | `admin.register` |
| Mobile login | `/admin/login/mobile` | `admin.login.mobile` |
| Verification code | `/admin/login/code` | `admin.login.code` |

### User panel (`/panel`)

| Page | URI | Route name |
|---|---|---|
| Dashboard | `/panel` | `panel.dashboard` |
| Orders | `/panel/orders` | `panel.orders.index` |
| Shipping orders | `/panel/orders/shipping` | `panel.orders.shipping` |
| Delivered orders | `/panel/orders/delivered` | `panel.orders.delivered` |
| Favorites | `/panel/favorites` | `panel.favorites` |
| Addresses | `/panel/addresses` | `panel.addresses` |
| Wallet | `/panel/wallet` | `panel.wallet` |
| Reviews | `/panel/reviews` | `panel.reviews` |
| Notifications | `/panel/notifications` | `panel.notifications` |
| Messages | `/panel/messages` | `panel.messages` |
| Profile | `/panel/profile` | `panel.profile` |
| Login | `/panel/login` | `panel.login` |
| Register | `/panel/register` | `panel.register` |
| Mobile login | `/panel/login/mobile` | `panel.login.mobile` |
| Mobile register | `/panel/register/mobile` | `panel.register.mobile` |
| Login code | `/panel/login/code` | `panel.login.code` |
| Register code | `/panel/register/code` | `panel.register.code` |

## Project Structure

```
routes/web.php                        All panel and front-end routes
resources/views/frontend/             Landing page views
resources/views/admin/                Admin panel views (dashboard, users, products, orders, auth, ...)
resources/views/panel/                User panel views (dashboard, orders, profile, auth, ...)
public/assets_back_end/assets_panel_admin/   Admin panel CSS, JS, fonts, images
public/assets_back_end/assets_panel_users/   User panel CSS, JS, fonts, images
public/assets_front_end/              Landing page CSS, JS, fonts
screenshots/                          README screenshots
```

## Getting Started

1. Create a new Laravel project (or use your own).
2. Copy `resources/views`, `routes/web.php`, and the folders under `public/assets_back_end` and `public/assets_front_end` into it.
3. Run `php artisan serve` and open `http://localhost:8000`.

No build step is needed: all styles and scripts are plain CSS and JS files.

## License

MIT License
