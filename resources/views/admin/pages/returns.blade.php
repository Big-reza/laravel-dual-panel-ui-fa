@extends('admin.layouts.panel')

@section('title', 'مدیریت مرجوعی‌ها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">مدیریت مرجوعی‌ها</h1>

    <div class="m-card m-scroll">
        <table class="m-table">
            <thead><tr><th>سفارش</th><th>کاربر</th><th>دلیل</th><th>وضعیت</th><th>عملیات</th></tr></thead>
            <tbody>
                <tr><td>ORD-2051</td><td>سارا احمدی</td><td>مغایرت کالا</td><td>در انتظار</td><td><button type="button" class="table-link">تأیید</button> <button type="button" class="table-link danger">رد</button></td></tr>
            </tbody>
        </table>
    </div>
@endsection
