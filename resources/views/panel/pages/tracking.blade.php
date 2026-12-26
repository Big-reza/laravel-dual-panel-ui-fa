@extends('panel.layouts.panel')

@section('title', 'پیگیری مرسوله')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">پیگیری مرسوله</h1>

    <div class="m-card m-scroll">
        <table class="m-table">
            <thead><tr><th>شماره سفارش</th><th>کد رهگیری</th><th>روش ارسال</th><th>وضعیت</th></tr></thead>
            <tbody><tr><td>ORD-2051</td><td>12345678901234</td><td>پست پیشتاز</td><td>در مسیر</td></tr></tbody>
        </table>
    </div>
@endsection
