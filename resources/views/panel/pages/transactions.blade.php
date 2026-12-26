@extends('panel.layouts.panel')

@section('title', 'تراکنش‌های من')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">تراکنش‌های من</h1>

    <div class="m-card m-scroll">
        <table class="m-table">
            <thead><tr><th>کد پیگیری</th><th>تاریخ</th><th>مبلغ</th><th>نوع</th><th>وضعیت</th></tr></thead>
            <tbody>
                <tr><td>TR-88012</td><td>۱۴۰۵/۱۰/۰۴</td><td>۵۰۰٬۰۰۰ تومان</td><td>شارژ کیف پول</td><td>موفق</td></tr>
            </tbody>
        </table>
    </div>
@endsection
