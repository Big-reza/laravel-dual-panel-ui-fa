@extends('panel.layouts.panel')

@section('title', 'ویرایش - خبرم کن')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">ویرایش - خبرم کن</h1>

    <form class="m-card m-form">
        <label>محصول
            <input type="text" name="product" value="کیبورد مکانیکی">
        </label>
        <label>موبایل
            <input type="text" name="mobile" value="09120000000">
        </label>
        <button type="button" class="m-btn">ذخیره تغییرات</button>
        <a class="table-link" href="{{ route('panel.stock-alerts.index') }}">بازگشت</a>
    </form>
@endsection
