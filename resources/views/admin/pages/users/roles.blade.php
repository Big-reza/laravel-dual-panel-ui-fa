@extends('admin.layouts.panel')

@section('title', 'دسترسی‌ها')
@section('page-title', 'دسترسی‌ها و نقش‌ها')
@section('page-subtitle', 'مدیریت سطح دسترسی کاربران')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_users.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">دسترسی‌ها و نقش‌ها</h1>
            <p class="page-subtitle">هر نقش چه بخش‌هایی از پنل را می‌بیند</p>
        </div>
        <span class="badge badge-admin">۳ نقش</span>
    </div>

    <div class="roles-grid">
        <section class="card role-card">
            <div class="role-card-head">
                <h2>مدیر کل</h2>
                <span class="badge badge-admin">دسترسی کامل</span>
            </div>
            <p class="role-desc">دسترسی به همه بخش‌های پنل، تنظیمات فروشگاه و مدیریت کاربران.</p>
            <ul class="permission-list">
                <li class="permission-chip">داشبورد</li>
                <li class="permission-chip">کاربران</li>
                <li class="permission-chip">محصولات</li>
                <li class="permission-chip">سفارش‌ها</li>
                <li class="permission-chip">پیام‌ها</li>
                <li class="permission-chip">تنظیمات</li>
            </ul>
        </section>

        <section class="card role-card">
            <div class="role-card-head">
                <h2>مدیر فروش</h2>
                <span class="badge badge-admin">محدود</span>
            </div>
            <p class="role-desc">مدیریت محصولات، سفارش‌ها و مشاهده گزارش‌های فروش.</p>
            <ul class="permission-list">
                <li class="permission-chip">داشبورد</li>
                <li class="permission-chip">محصولات</li>
                <li class="permission-chip">سفارش‌ها</li>
                <li class="permission-chip">پیام‌ها</li>
            </ul>
        </section>

        <section class="card role-card">
            <div class="role-card-head">
                <h2>پشتیبانی</h2>
                <span class="badge badge-admin">محدود</span>
            </div>
            <p class="role-desc">مشاهده سفارش‌ها و پاسخ به پیام‌های تماس کاربران.</p>
            <ul class="permission-list">
                <li class="permission-chip">داشبورد</li>
                <li class="permission-chip">سفارش‌ها</li>
                <li class="permission-chip">پیام‌ها</li>
            </ul>
        </section>
    </div>

    <section class="card">
        <header class="card-head">
            <h2>جدول دسترسی‌ها</h2>
            <span class="badge badge-admin">آماده اتصال به بک‌اند</span>
        </header>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>بخش</th>
                        <th>مدیر کل</th>
                        <th>مدیر فروش</th>
                        <th>پشتیبانی</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>مدیریت کاربران</td>
                        <td><span class="badge badge-success">کامل</span></td>
                        <td><span class="badge badge-danger">ندارد</span></td>
                        <td><span class="badge badge-danger">ندارد</span></td>
                    </tr>
                    <tr>
                        <td>محصولات</td>
                        <td><span class="badge badge-success">کامل</span></td>
                        <td><span class="badge badge-success">کامل</span></td>
                        <td><span class="badge badge-danger">ندارد</span></td>
                    </tr>
                    <tr>
                        <td>سفارش‌ها</td>
                        <td><span class="badge badge-success">کامل</span></td>
                        <td><span class="badge badge-success">کامل</span></td>
                        <td><span class="badge badge-warning">مشاهده</span></td>
                    </tr>
                    <tr>
                        <td>تنظیمات فروشگاه</td>
                        <td><span class="badge badge-success">کامل</span></td>
                        <td><span class="badge badge-danger">ندارد</span></td>
                        <td><span class="badge badge-danger">ندارد</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
