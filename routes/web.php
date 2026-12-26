<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Front-end (public site)
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('frontend.pages.home'))->name('home');

/*
|--------------------------------------------------------------------------
| First-time setup wizard
|--------------------------------------------------------------------------
*/
Route::get('setup', fn () => view('admin.pages.setup'))->name('setup');

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', fn () => view('admin.pages.dashboard'))->name('dashboard');
    Route::get('payment-methods', fn () => view('admin.pages.payment-methods'))->name('payment-methods');
    Route::get('suppliers', fn () => view('admin.pages.suppliers'))->name('suppliers');
    Route::get('notifications', fn () => view('admin.pages.notifications'))->name('notifications');
    Route::get('returns', fn () => view('admin.pages.returns'))->name('returns');
    Route::get('invoices', fn () => view('admin.pages.invoices'))->name('invoices');
    Route::get('inventory', fn () => view('admin.pages.inventory'))->name('inventory');

    /* New modules */
    Route::get('warranty', fn () => view('admin.pages.warranty.index'))->name('warranty.index');
    Route::get('warranty/create', fn () => view('admin.pages.warranty.create'))->name('warranty.create');
    Route::get('warranty/edit', fn () => view('admin.pages.warranty.edit'))->name('warranty.edit');
    Route::get('stock-alerts', fn () => view('admin.pages.stock-alerts.index'))->name('stock-alerts.index');
    Route::get('stock-alerts/create', fn () => view('admin.pages.stock-alerts.create'))->name('stock-alerts.create');
    Route::get('stock-alerts/edit', fn () => view('admin.pages.stock-alerts.edit'))->name('stock-alerts.edit');
    Route::get('rewards', fn () => view('admin.pages.rewards.index'))->name('rewards.index');
    Route::get('rewards/create', fn () => view('admin.pages.rewards.create'))->name('rewards.create');
    Route::get('rewards/edit', fn () => view('admin.pages.rewards.edit'))->name('rewards.edit');
    Route::get('faq', fn () => view('admin.pages.faq.index'))->name('faq.index');
    Route::get('faq/create', fn () => view('admin.pages.faq.create'))->name('faq.create');
    Route::get('faq/edit', fn () => view('admin.pages.faq.edit'))->name('faq.edit');


    Route::get('login', fn () => view('admin.pages.auth.login'))->name('login');
    Route::get('register', fn () => view('admin.pages.auth.register'))->name('register');
    Route::get('login/mobile', fn () => view('admin.pages.auth.mobile-login'))->name('login.mobile');
    Route::get('login/code', fn () => view('admin.pages.auth.code'))->name('login.code');
    Route::get('login/forgot', fn () => view('admin.pages.auth.forgot-password'))->name('login.forgot');
    Route::get('login/reset', fn () => view('admin.pages.auth.reset-password'))->name('login.reset');

    Route::get('users', fn () => view('admin.pages.users.index'))->name('users.index');
    Route::get('users/create', fn () => view('admin.pages.users.create'))->name('users.create');
    Route::get('users/roles', fn () => view('admin.pages.users.roles'))->name('users.roles');

    Route::get('products', fn () => view('admin.pages.products.index'))->name('products.index');
    Route::get('products/create', fn () => view('admin.pages.products.create'))->name('products.create');
    Route::get('products/categories', fn () => view('admin.pages.products.categories'))->name('products.categories');
    Route::get('products/comments', fn () => view('admin.pages.comments'))->name('products.comments');
    Route::get('products/{id}/edit', fn () => view('admin.pages.products.edit'))->name('products.edit');

    Route::get('orders', fn () => view('admin.pages.orders'))->name('orders.index');
    Route::get('orders/create', fn () => view('admin.pages.orders.create'))->name('orders.create');
    Route::get('orders/{id}', fn () => view('admin.pages.orders.show'))->name('orders.show');

    /* Content: blog posts, categories, tags and comments */
    Route::get('blog', fn () => view('admin.pages.blog.index'))->name('blog.index');
    Route::get('blog/create', fn () => view('admin.pages.blog.create'))->name('blog.create');
    Route::get('blog/categories', fn () => view('admin.pages.blog.categories'))->name('blog.categories');
    Route::get('blog/comments', fn () => view('admin.pages.blog.comments'))->name('blog.comments');
    Route::get('blog/{slug}/edit', fn () => view('admin.pages.blog.edit'))->name('blog.edit');

    /* Site appearance and system pages */
    Route::get('menus', fn () => view('admin.pages.menus'))->name('menus');
    Route::get('sitemap', fn () => view('admin.pages.sitemap'))->name('sitemap');
    Route::get('logs', fn () => view('admin.pages.logs'))->name('logs');

    /* Support tickets */
    Route::get('tickets', fn () => view('admin.pages.tickets.index'))->name('tickets.index');
    Route::get('tickets/{id}', fn () => view('admin.pages.tickets.show'))->name('tickets.show');

    Route::get('contacts', fn () => view('admin.pages.contacts'))->name('contacts');
    Route::get('reports', fn () => view('admin.pages.reports'))->name('reports');
    Route::get('profits', fn () => view('admin.pages.profits'))->name('profits');
    Route::get('discounts', fn () => view('admin.pages.discounts'))->name('discounts');
    Route::get('banners', fn () => view('admin.pages.banners'))->name('banners');
    Route::get('shipping', fn () => view('admin.pages.shipping'))->name('shipping');

    Route::get('settings', fn () => view('admin.pages.settings'))->name('settings');
    Route::get('profile', fn () => view('admin.pages.profile'))->name('profile');
});

/*
|--------------------------------------------------------------------------
| Users panel
|--------------------------------------------------------------------------
*/
Route::prefix('panel')->name('panel.')->group(function (): void {
    Route::get('/', fn () => view('panel.pages.dashboard'))->name('dashboard');
    Route::get('preferences', fn () => view('panel.pages.preferences'))->name('preferences');
    Route::get('questions', fn () => view('panel.pages.questions'))->name('questions');
    Route::get('gift-cards', fn () => view('panel.pages.gift-cards'))->name('gift-cards');
    Route::get('transactions', fn () => view('panel.pages.transactions'))->name('transactions');
    Route::get('invoices', fn () => view('panel.pages.invoices'))->name('invoices');
    Route::get('tracking', fn () => view('panel.pages.tracking'))->name('tracking');
    Route::get('checkout', fn () => view('panel.pages.checkout'))->name('checkout');

    /* New modules */
    Route::get('warranty', fn () => view('panel.pages.warranty.index'))->name('warranty.index');
    Route::get('warranty/create', fn () => view('panel.pages.warranty.create'))->name('warranty.create');
    Route::get('warranty/edit', fn () => view('panel.pages.warranty.edit'))->name('warranty.edit');
    Route::get('stock-alerts', fn () => view('panel.pages.stock-alerts.index'))->name('stock-alerts.index');
    Route::get('stock-alerts/edit', fn () => view('panel.pages.stock-alerts.edit'))->name('stock-alerts.edit');
    Route::get('rewards', fn () => view('panel.pages.rewards.index'))->name('rewards.index');
    Route::get('faq', fn () => view('panel.pages.faq.index'))->name('faq.index');


    Route::get('login', fn () => view('panel.pages.auth.login'))->name('login');
    Route::get('register', fn () => view('panel.pages.auth.register'))->name('register');
    Route::get('login/mobile', fn () => view('panel.pages.auth.mobile-login'))->name('login.mobile');
    Route::get('login/code', fn () => view('panel.pages.auth.code'))->name('login.code');
    Route::get('login/forgot', fn () => view('panel.pages.auth.forgot-password'))->name('login.forgot');
    Route::get('login/reset', fn () => view('panel.pages.auth.reset-password'))->name('login.reset');
    Route::get('register/mobile', fn () => view('panel.pages.auth.register-mobile'))->name('register.mobile');
    Route::get('register/code', fn () => view('panel.pages.auth.register-code'))->name('register.code');

    Route::get('orders', fn () => view('panel.pages.orders.index'))->name('orders.index');
    Route::get('orders/shipping', fn () => view('panel.pages.orders.shipping'))->name('orders.shipping');
    Route::get('orders/delivered', fn () => view('panel.pages.orders.delivered'))->name('orders.delivered');
    Route::get('orders/{id}', fn () => view('panel.pages.orders.show'))->name('orders.show');

    Route::get('cart', fn () => view('panel.pages.cart'))->name('cart');

    Route::get('tickets', fn () => view('panel.pages.tickets.index'))->name('tickets.index');
    Route::get('tickets/create', fn () => view('panel.pages.tickets.create'))->name('tickets.create');
    Route::get('tickets/{id}', fn () => view('panel.pages.tickets.show'))->name('tickets.show');

    Route::get('favorites', fn () => view('panel.pages.favorites'))->name('favorites');
    Route::get('addresses', fn () => view('panel.pages.addresses'))->name('addresses');
    Route::get('wallet', fn () => view('panel.pages.wallet'))->name('wallet');
    Route::get('discounts', fn () => view('panel.pages.discounts'))->name('discounts');
    Route::get('returns', fn () => view('panel.pages.returns'))->name('returns');
    Route::get('reviews', fn () => view('panel.pages.reviews'))->name('reviews');
    Route::get('notifications', fn () => view('panel.pages.notifications'))->name('notifications');
    Route::get('profile', fn () => view('panel.pages.profile'))->name('profile');
});
