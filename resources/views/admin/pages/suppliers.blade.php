@extends('admin.layouts.panel')

@section('title', 'تأمین‌کنندگان')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">تأمین‌کنندگان</h1>

    <form class="m-card m-form">
        <label>نام تأمین‌کننده<input type="text" name="name"></label>
        <label>تلفن<input type="tel" name="phone"></label>
        <button type="button" class="m-btn">افزودن</button>
    </form>

    <div class="m-card m-scroll">
        <table class="m-table">
            <thead><tr><th>نام</th><th>تلفن</th><th>تعداد کالا</th><th>عملیات</th></tr></thead>
            <tbody>
                <tr><td>پخش آریا</td><td>02100000000</td><td>۲۴</td><td><button type="button" class="table-link">ویرایش</button> <button type="button" class="table-link danger">حذف</button></td></tr>
            </tbody>
        </table>
    </div>
@endsection
