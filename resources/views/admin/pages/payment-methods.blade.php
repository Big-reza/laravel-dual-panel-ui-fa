@extends('admin.layouts.panel')

@section('title', 'روش‌های پرداخت')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">روش‌های پرداخت</h1>

    <form class="m-card m-form">
        <label class="m-check"><input type="checkbox" name="online" checked> درگاه آنلاین</label>
        <label class="m-check"><input type="checkbox" name="wallet" checked> کیف پول</label>
        <label class="m-check"><input type="checkbox" name="cod" checked> پرداخت در محل</label>
        <button type="button" class="m-btn">ذخیره تغییرات</button>
    </form>

@endsection
