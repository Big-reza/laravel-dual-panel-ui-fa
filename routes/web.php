<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Front-end (public site)
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('frontend.home'))->name('home');

/*
|--------------------------------------------------------------------------
| First-time setup wizard
|--------------------------------------------------------------------------
*/
Route::get('setup', fn () => view('admin.setup'))->name('setup');

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', fn () => view('admin.dashboard'))->name('dashboard');

    Route::get('login', fn () => view('admin.auth.login'))->name('login');
    Route::get('register', fn () => view('admin.auth.register'))->name('register');
    Route::get('login/mobile', fn () => view('admin.auth.mobile-login'))->name('login.mobile');
    Route::get('login/code', fn () => view('admin.auth.code'))->name('login.code');
    Route::get('login/forgot', fn () => view('admin.auth.forgot-password'))->name('login.forgot');
    Route::get('login/reset', fn () => view('admin.auth.reset-password'))->name('login.reset');

    Route::get('users', fn () => view('admin.users.index'))->name('users.index');
    Route::get('users/create', fn () => view('admin.users.create'))->name('users.create');
    Route::get('users/roles', fn () => view('admin.users.roles'))->name('users.roles');

    Route::get('products', fn () => view('admin.products.index'))->name('products.index');
    Route::get('products/create', fn () => view('admin.products.create'))->name('products.create');
    Route::get('products/categories', fn () => view('admin.products.categories'))->name('products.categories');
    Route::get('products/comments', fn () => view('admin.comments'))->name('products.comments');
    Route::get('products/{id}/edit', fn () => view('admin.products.edit'))->name('products.edit');

    Route::get('orders', fn () => view('admin.orders'))->name('orders.index');
    Route::get('orders/create', fn () => view('admin.orders.create'))->name('orders.create');
    Route::get('orders/{id}', fn () => view('admin.orders.show'))->name('orders.show');

    /* Content: blog posts, categories, tags and comments */
    Route::get('blog', fn () => view('admin.blog.index'))->name('blog.index');
    Route::get('blog/create', fn () => view('admin.blog.create'))->name('blog.create');
    Route::get('blog/categories', fn () => view('admin.blog.categories'))->name('blog.categories');
    Route::get('blog/comments', fn () => view('admin.blog.comments'))->name('blog.comments');
    Route::get('blog/{slug}/edit', fn () => view('admin.blog.edit'))->name('blog.edit');

    /* Site appearance and system pages */
    Route::get('menus', fn () => view('admin.menus'))->name('menus');
    Route::get('sitemap', fn () => view('admin.sitemap'))->name('sitemap');
    Route::get('logs', fn () => view('admin.logs'))->name('logs');

    /* Support tickets */
    Route::get('tickets', fn () => view('admin.tickets.index'))->name('tickets.index');
    Route::get('tickets/{id}', fn () => view('admin.tickets.show'))->name('tickets.show');

    Route::get('contacts', fn () => view('admin.contacts'))->name('contacts');
    Route::get('reports', fn () => view('admin.reports'))->name('reports');
    Route::get('profits', fn () => view('admin.profits'))->name('profits');
    Route::get('discounts', fn () => view('admin.discounts'))->name('discounts');
    Route::get('banners', fn () => view('admin.banners'))->name('banners');
    Route::get('shipping', fn () => view('admin.shipping'))->name('shipping');

    Route::get('settings', fn () => view('admin.settings'))->name('settings');
    Route::get('profile', fn () => view('admin.profile'))->name('profile');
});

/*
|--------------------------------------------------------------------------
| Users panel
|--------------------------------------------------------------------------
*/
Route::prefix('panel')->name('panel.')->group(function (): void {
    Route::get('/', fn () => view('panel.dashboard'))->name('dashboard');

    Route::get('login', fn () => view('panel.auth.login'))->name('login');
    Route::get('register', fn () => view('panel.auth.register'))->name('register');
    Route::get('login/mobile', fn () => view('panel.auth.mobile-login'))->name('login.mobile');
    Route::get('login/code', fn () => view('panel.auth.code'))->name('login.code');
    Route::get('login/forgot', fn () => view('panel.auth.forgot-password'))->name('login.forgot');
    Route::get('login/reset', fn () => view('panel.auth.reset-password'))->name('login.reset');
    Route::get('register/mobile', fn () => view('panel.auth.register-mobile'))->name('register.mobile');
    Route::get('register/code', fn () => view('panel.auth.register-code'))->name('register.code');

    Route::get('orders', fn () => view('panel.orders.index'))->name('orders.index');
    Route::get('orders/shipping', fn () => view('panel.orders.shipping'))->name('orders.shipping');
    Route::get('orders/delivered', fn () => view('panel.orders.delivered'))->name('orders.delivered');
    Route::get('orders/{id}', fn () => view('panel.orders.show'))->name('orders.show');

    Route::get('cart', fn () => view('panel.cart'))->name('cart');

    Route::get('tickets', fn () => view('panel.tickets.index'))->name('tickets.index');
    Route::get('tickets/create', fn () => view('panel.tickets.create'))->name('tickets.create');
    Route::get('tickets/{id}', fn () => view('panel.tickets.show'))->name('tickets.show');

    Route::get('favorites', fn () => view('panel.favorites'))->name('favorites');
    Route::get('addresses', fn () => view('panel.addresses'))->name('addresses');
    Route::get('wallet', fn () => view('panel.wallet'))->name('wallet');
    Route::get('discounts', fn () => view('panel.discounts'))->name('discounts');
    Route::get('returns', fn () => view('panel.returns'))->name('returns');
    Route::get('reviews', fn () => view('panel.reviews'))->name('reviews');
    Route::get('notifications', fn () => view('panel.notifications'))->name('notifications');
    Route::get('profile', fn () => view('panel.profile'))->name('profile');
});
