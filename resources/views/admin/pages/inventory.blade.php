@extends('admin.layouts.panel')

@section('title', 'موجودی انبار')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">موجودی انبار</h1>

    <div class="m-card m-scroll">
        <table class="m-table">
            <thead><tr><th>کالا</th><th>کد کالا</th><th>موجودی</th><th>وضعیت</th></tr></thead>
            <tbody><tr><td>هدفون بی‌سیم</td><td>PR-104</td><td>۳</td><td>رو به اتمام</td></tr></tbody>
        </table>
    </div>
@endsection
