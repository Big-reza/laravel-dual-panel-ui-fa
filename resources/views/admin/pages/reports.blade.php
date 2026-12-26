@extends('admin.layouts.panel')

@section('title', 'گزارش فروش')
@section('page-title', 'گزارش فروش')
@section('page-subtitle', 'نمای کلی فروش فروشگاه')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_blocks.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_reports.css') }}">
@endpush

@section('content')
    <div class="tiles">
        <div class="box"><span class="muted">فروش این ماه</span><strong>۴۸٬۵۰۰٬۰۰۰ تومان</strong></div>
        <div class="box"><span class="muted">تعداد سفارش</span><strong>۱۲۶</strong></div>
        <div class="box"><span class="muted">میانگین هر سفارش</span><strong>۳۸۵٬۰۰۰ تومان</strong></div>
    </div>
    <div class="box">
        <h2>فروش شش ماه اخیر</h2>
        <div class="bars">
            @foreach (['تیر' => 40, 'مرداد' => 55, 'شهریور' => 48, 'مهر' => 70, 'آبان' => 62, 'آذر' => 90] as $month => $percent)
                <div><i style="height: {{ $percent }}%"></i>{{ $month }}</div>
            @endforeach
        </div>
    </div>
    <div class="box">
        <h2>پرفروش‌ترین محصولات</h2>
        @php
        $products = [
            ['هدفون بی‌سیم', '۴۲', '۱۸٬۹۰۰٬۰۰۰'],
            ['ساعت هوشمند', '۲۷', '۱۶٬۲۰۰٬۰۰۰'],
        ];
        @endphp
        <table class="list-table">
            <thead><tr><th>محصول</th><th>تعداد</th><th>فروش</th></tr></thead>
            <tbody>
                @foreach ($products as $row)
                    <tr>@foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
