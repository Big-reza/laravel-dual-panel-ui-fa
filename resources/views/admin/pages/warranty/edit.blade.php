@extends('admin.layouts.panel')

@section('title', 'ویرایش - درخواست‌های گارانتی')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">ویرایش - درخواست‌های گارانتی</h1>

    <form class="m-card m-form">
        <label>محصول
            <input type="text" name="product" value="هدفون بی‌سیم">
        </label>
        <label>شماره سریال
            <input type="text" name="serial" value="SN-48213">
        </label>
        <button type="button" class="m-btn">ذخیره تغییرات</button>
        <a class="table-link" href="{{ route('admin.warranty.index') }}">بازگشت</a>
    </form>
@endsection
