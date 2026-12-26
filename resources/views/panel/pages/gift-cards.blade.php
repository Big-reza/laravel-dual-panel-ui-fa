@extends('panel.layouts.panel')

@section('title', 'کارت هدیه')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">کارت هدیه</h1>

    <form class="m-card m-form">
        <label>کد کارت هدیه<input type="text" name="gift_code" dir="ltr"></label>
        <button type="button" class="m-btn">ثبت کارت</button>
    </form>

    <div class="m-card m-scroll">
        <table class="m-table">
            <thead><tr><th>کد</th><th>مبلغ</th><th>وضعیت</th></tr></thead>
            <tbody>
                <tr><td>GF-7K4QX</td><td>۲۰۰٬۰۰۰ تومان</td><td>فعال</td></tr>
            </tbody>
        </table>
    </div>
@endsection
