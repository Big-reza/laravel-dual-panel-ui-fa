@extends('admin.layouts.panel')

@section('title', 'بنرها')
@section('page-title', 'بنرها')
@section('page-subtitle', 'تصاویر صفحهٔ اصلی')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_blocks.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_banners.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_banners.js') }}" defer></script>
@endpush

@section('content')
    <div class="box">
        <h2>بنر تازه</h2>
        <div class="fields">
            <label>عنوان<input class="form-input" type="text" name="title"></label>
            <label>تصویر<input class="form-input" type="file" name="image" accept="image/*" data-banner-file></label>
            <button type="button" class="btn btn-primary">ذخیره</button>
        </div>
        <img class="banner-preview" alt="پیش‌نمایش بنر" data-banner-preview hidden>
    </div>
@endsection
