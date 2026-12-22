@extends('panel.layouts.panel')

@section('title', 'اعلان‌ها')
@section('page-title', 'اعلان‌ها')
@section('page-subtitle', 'تازه‌ترین رویدادهای حساب شما')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/blocks.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/notifications.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/notifications.js') }}" defer></script>
@endpush

@section('content')
    <div class="box">
        <button type="button" class="btn btn-outline" data-read-all>خواندن همه</button>
        @foreach (['سفارش شما ارسال شد' => true, 'پاسخ پشتیبانی آماده است' => true, 'کد تخفیف برای شما فعال شد' => false] as $text => $unread)
            <div class="notice {{ $unread ? 'is-new' : '' }}">{{ $text }}</div>
        @endforeach
    </div>
@endsection
