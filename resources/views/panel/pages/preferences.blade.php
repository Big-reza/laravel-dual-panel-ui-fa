@extends('panel.layouts.panel')

@section('title', 'تنظیمات اعلان‌ها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">تنظیمات اعلان‌ها</h1>

    <form class="m-card m-form">
        <label class="m-check"><input type="checkbox" name="sms" checked> پیامک وضعیت سفارش</label>
        <label class="m-check"><input type="checkbox" name="email" checked> ایمیل تخفیف‌ها</label>
        <label class="m-check"><input type="checkbox" name="stock" checked> خبر موجود شدن کالا</label>
        <button type="button" class="m-btn">ذخیره تغییرات</button>
    </form>

@endsection
