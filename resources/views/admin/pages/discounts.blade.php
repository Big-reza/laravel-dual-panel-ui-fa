@extends('admin.layouts.panel')

@section('title', 'کدهای تخفیف')
@section('page-title', 'کدهای تخفیف')
@section('page-subtitle', 'ساخت و مدیریت کدها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_blocks.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_discount-code.js') }}" defer></script>
@endpush

@section('content')
    <div class="box">
        <h2>کد تازه</h2>
        <div class="fields">
            <label>کد<input class="form-input" type="text" name="code" id="coupon-input" dir="ltr"></label>
            <button type="button" class="btn btn-outline" data-generate-code="coupon-input">ساخت خودکار</button>
            <label>درصد تخفیف<input class="form-input" type="number" name="percent"></label>
            <label>تاریخ پایان<input class="form-input" type="date" name="expires_at"></label>
            <button type="button" class="btn btn-primary">ساخت کد</button>
        </div>
    </div>
    <div class="box">
        <h2>کدهای موجود</h2>
        @php
        $codes = [
            ['WELCOME10', '۱۰٪', '۳۴', 'فعال'],
            ['YALDA20', '۲۰٪', '۱۲', 'منقضی'],
        ];
        @endphp
        <table class="list-table">
            <thead><tr><th>کد</th><th>درصد</th><th>استفاده</th><th>وضعیت</th></tr></thead>
            <tbody>
                @foreach ($codes as $row)
                    <tr>@foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
