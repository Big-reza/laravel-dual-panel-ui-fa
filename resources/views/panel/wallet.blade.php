@extends('panel.layouts.panel')

@section('title', 'کیف پول')
@section('page-title', 'کیف پول')
@section('page-subtitle', 'موجودی و تراکنش‌ها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/blocks.css') }}">
@endpush

@section('content')
    <div class="tiles">
        <div class="box"><span class="muted">موجودی</span><strong>۳۵۰٬۰۰۰ تومان</strong></div>
        <div class="box"><span class="muted">خرید با کیف پول</span><strong>۱٬۲۰۰٬۰۰۰ تومان</strong></div>
    </div>
    <div class="box">
        <h2>افزایش موجودی</h2>
        <div class="fields">
            <label>مبلغ (تومان)<input class="form-input" type="number" name="amount"></label>
            <button type="button" class="btn btn-primary">پرداخت</button>
        </div>
    </div>
    <div class="box">
        <h2>تراکنش‌ها</h2>
        @php
        $transactions = [
            ['شارژ کیف پول', '۱۴۰۵/۰۹/۲۸', '+۵۰۰٬۰۰۰'],
            ['خرید سفارش', '۱۴۰۵/۰۹/۲۵', '−۱۵۰٬۰۰۰'],
        ];
        @endphp
        <table class="list-table">
            <thead><tr><th>شرح</th><th>تاریخ</th><th>مبلغ</th></tr></thead>
            <tbody>
                @foreach ($transactions as $row)
                    <tr>@foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
