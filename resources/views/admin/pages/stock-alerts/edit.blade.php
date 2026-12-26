@extends('admin.layouts.panel')

@section('title', 'ویرایش - لیست انتظار موجودی')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">ویرایش - لیست انتظار موجودی</h1>

    <form class="m-card m-form">
        <label>محصول
            <input type="text" name="product" value="کیبورد مکانیکی">
        </label>
        <label>موبایل
            <input type="text" name="mobile" value="09120000000">
        </label>
        <button type="button" class="m-btn">ذخیره تغییرات</button>
        <a class="table-link" href="{{ route('admin.stock-alerts.index') }}">بازگشت</a>
    </form>
@endsection
