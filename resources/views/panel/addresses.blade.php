@extends('panel.layouts.panel')

@section('title', 'آدرس‌های من')
@section('page-title', 'آدرس‌های من')
@section('page-subtitle', 'نشانی‌های ارسال سفارش')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/blocks.css') }}">
@endpush

@section('content')
    <div class="tiles">
        @foreach (['خانه' => 'تهران، خیابان نمونه، پلاک ۱۲', 'محل کار' => 'تهران، میدان نمونه، پلاک ۵'] as $label => $address)
            <div class="box"><h2>{{ $label }}</h2><p class="muted">{{ $address }}</p></div>
        @endforeach
    </div>
    <details class="box">
        <summary>افزودن آدرس تازه</summary>
        <div class="fields">
            <label>عنوان<input class="form-input" type="text" name="title"></label>
            <label>نشانی کامل<input class="form-input" type="text" name="address"></label>
            <label>کد پستی<input class="form-input" type="text" name="postal_code"></label>
            <button type="button" class="btn btn-primary">ذخیره</button>
        </div>
    </details>
@endsection
