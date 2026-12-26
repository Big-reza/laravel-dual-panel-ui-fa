@extends('admin.layouts.panel')

@section('title', 'افزودن - باشگاه مشتریان')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">افزودن - باشگاه مشتریان</h1>

    <form class="m-card m-form">
        <label>عنوان
            <input type="text" name="title">
        </label>
        <label>امتیاز
            <input type="text" name="points">
        </label>
        <button type="button" class="m-btn">ثبت</button>
        <a class="table-link" href="{{ route('admin.rewards.index') }}">بازگشت</a>
    </form>
@endsection
