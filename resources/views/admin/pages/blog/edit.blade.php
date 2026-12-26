@extends('admin.layouts.panel')

@section('title', 'ویرایش نوشته')
@section('page-title', 'ویرایش نوشته')
@section('page-subtitle', 'تغییر مقاله وبلاگ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_blog.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">ویرایش نوشته</h1>
            <p class="page-subtitle">تغییرات مقاله را بررسی و ذخیره کنید</p>
        </div>
        <div class="toolbar">
            <button type="button" class="btn btn-outline" data-toast="پیش‌نمایش مقاله فقط ظاهر است">مشاهده صفحه</button>
            <a href="{{ route('admin.blog.index') }}" class="btn btn-outline">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M11 18l-6-6 6-6"/>
                </svg>
                بازگشت به لیست
            </a>
        </div>
    </div>

    @include('admin.pages.blog.partials.form', ['isEdit' => true])

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_blog.js') }}" defer></script>
@endpush
