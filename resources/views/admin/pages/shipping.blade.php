@extends('admin.layouts.panel')

@section('title', 'روش‌های ارسال')
@section('page-title', 'روش‌های ارسال')
@section('page-subtitle', 'هزینه و زمان تحویل')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_blocks.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_shipping.css') }}">
@endpush

@section('content')
    <div class="tiles">
        @foreach (['پست پیشتاز' => '۶۰٬۰۰۰ تومان · ۳ تا ۵ روز', 'پیک موتوری' => '۹۰٬۰۰۰ تومان · همان روز', 'تحویل حضوری' => 'رایگان'] as $name => $info)
            <label class="box ship-item">
                <input type="checkbox" name="methods[]" value="{{ $name }}" checked>
                <span><strong>{{ $name }}</strong><span class="muted">{{ $info }}</span></span>
            </label>
        @endforeach
    </div>
@endsection
