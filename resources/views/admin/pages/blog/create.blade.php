@extends('admin.layouts.panel')

@section('title', 'نوشته جدید')
@section('page-title', 'نوشته جدید')
@section('page-subtitle', 'ساخت مقاله برای وبلاگ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_blog.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">نوشته جدید</h1>
            <p class="page-subtitle">اطلاعات مقاله را وارد و آن را منتشر کنید</p>
        </div>
        <a href="{{ route('admin.blog.index') }}" class="btn btn-outline">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M11 18l-6-6 6-6"/>
            </svg>
            بازگشت به لیست نوشته‌ها
        </a>
    </div>

    @include('admin.pages.blog.partials.form')

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_blog.js') }}" defer></script>
@endpush
