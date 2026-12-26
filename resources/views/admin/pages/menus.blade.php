@extends('admin.layouts.panel')

@section('title', 'منوی سایت')
@section('page-title', 'منوی سایت')
@section('page-subtitle', 'مدیریت لینک‌های هدر و فوتر سایت')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_menus.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">منوی سایت</h1>
            <p class="page-subtitle">لینک‌های منوی هدر، فوتر و منوی موبایل را مدیریت کنید</p>
        </div>
        <span class="badge badge-admin">۶ آیتم</span>
    </div>

    @php
        // Sample menu items for the appearance only
        $menuItems = [
            ['title' => 'صفحه اصلی', 'link' => '/', 'position' => 'هدر', 'position_class' => 'badge-admin', 'order' => '۱', 'active' => true],
            ['title' => 'فروشگاه', 'link' => '/shop', 'position' => 'هدر', 'position_class' => 'badge-admin', 'order' => '۲', 'active' => true],
            ['title' => 'وبلاگ', 'link' => '/blog', 'position' => 'هدر', 'position_class' => 'badge-admin', 'order' => '۳', 'active' => true],
            ['title' => 'درباره ما', 'link' => '/about', 'position' => 'فوتر', 'position_class' => 'badge-success', 'order' => '۱', 'active' => true],
            ['title' => 'تماس با ما', 'link' => '/contact', 'position' => 'فوتر', 'position_class' => 'badge-success', 'order' => '۲', 'active' => true],
            ['title' => 'پیگیری سفارش', 'link' => '/order/track', 'position' => 'موبایل', 'position_class' => 'badge-warning', 'order' => '۱', 'active' => false],
        ];
    @endphp

    <div class="menus-layout">
        <section class="card">
            <header class="card-head">
                <h2>آیتم‌های منو</h2>
                <span class="menus-hint">ترتیب نمایش با ستون ترتیب مشخص می‌شود</span>
            </header>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>عنوان</th>
                            <th>لینک</th>
                            <th>جایگاه</th>
                            <th>ترتیب</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($menuItems as $item)
                            <tr>
                                <td><strong>{{ $item['title'] }}</strong></td>
                                <td><span class="menu-link" dir="ltr">{{ $item['link'] }}</span></td>
                                <td><span class="badge {{ $item['position_class'] }}">{{ $item['position'] }}</span></td>
                                <td>{{ $item['order'] }}</td>
                                <td>
                                    @if ($item['active'])
                                        <span class="badge badge-success">فعال</span>
                                    @else
                                        <span class="badge badge-danger">غیرفعال</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <button type="button" class="table-link" data-toast="ویرایش آیتم منو (فقط ظاهر)">ویرایش</button>
                                        <button type="button" class="table-link danger" data-toast="آیتم منو حذف شد (فقط ظاهر)">حذف</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="menus-side">
            <section class="card form-card">
                <header class="card-head">
                    <h2>افزودن آیتم منو</h2>
                </header>
                <div class="form-grid">
                    <div class="form-group is-full">
                        <label class="form-label" for="menu-title">عنوان</label>
                        <input type="text" class="form-input" id="menu-title" placeholder="مثلاً: سوالات متداول">
                    </div>

                    <div class="form-group is-full">
                        <label class="form-label" for="menu-link">لینک</label>
                        <input type="text" class="form-input" id="menu-link" placeholder="/faq" dir="ltr">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="menu-position">جایگاه</label>
                        <select class="form-select" id="menu-position">
                            <option>هدر</option>
                            <option>فوتر</option>
                            <option>موبایل</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="menu-order">ترتیب</label>
                        <input type="number" class="form-input" id="menu-order" value="1" min="1" dir="ltr">
                    </div>

                    <div class="form-group is-full">
                        <label class="form-label" for="menu-status">وضعیت</label>
                        <select class="form-select" id="menu-status">
                            <option>فعال</option>
                            <option>غیرفعال</option>
                        </select>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-primary" data-toast="آیتم منو ذخیره شد (فقط ظاهر)">ذخیره آیتم</button>
                </div>
            </section>

            <section class="card menus-note">
                <header class="card-head">
                    <h2>راهنما</h2>
                </header>
                <ul>
                    <li>هر آیتم فقط در جایگاه انتخاب‌شده نمایش داده می‌شود.</li>
                    <li>آیتم‌های غیرفعال در سایت دیده نمی‌شوند.</li>
                    <li>برای ساخت زیرمنو، آیتم‌ها را با ترتیب پشت سر هم بچینید.</li>
                </ul>
            </section>
        </aside>
    </div>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection
