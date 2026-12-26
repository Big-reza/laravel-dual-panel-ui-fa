@extends('admin.layouts.panel')

@section('title', 'ویرایش - باشگاه مشتریان')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">ویرایش - باشگاه مشتریان</h1>

    <form class="m-card m-form">
        <label>عنوان
            <input type="text" name="title" value="خرید اول">
        </label>
        <label>امتیاز
            <input type="text" name="points" value="۱۰۰">
        </label>
        <button type="button" class="m-btn">ذخیره تغییرات</button>
        <a class="table-link" href="{{ route('admin.rewards.index') }}">بازگشت</a>
    </form>
@endsection
