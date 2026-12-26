@extends('admin.layouts.panel')

@section('title', 'افزودن - درخواست‌های گارانتی')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">افزودن - درخواست‌های گارانتی</h1>

    <form class="m-card m-form">
        <label>محصول
            <input type="text" name="product">
        </label>
        <label>شماره سریال
            <input type="text" name="serial">
        </label>
        <button type="button" class="m-btn">ثبت</button>
        <a class="table-link" href="{{ route('admin.warranty.index') }}">بازگشت</a>
    </form>
@endsection
