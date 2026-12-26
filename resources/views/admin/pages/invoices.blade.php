@extends('admin.layouts.panel')

@section('title', 'فاکتورها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">فاکتورها</h1>

    <div class="m-card m-scroll">
        <table class="m-table">
            <thead><tr><th>شماره</th><th>تاریخ</th><th>مبلغ</th><th>وضعیت</th><th>عملیات</th></tr></thead>
            <tbody>
                <tr><td>INV-1042</td><td>۱۴۰۵/۱۰/۰۲</td><td>۱٬۲۵۰٬۰۰۰ تومان</td><td>پرداخت شده</td><td><button type="button" class="table-link">مشاهده</button></td></tr>
            </tbody>
        </table>
    </div>
@endsection
