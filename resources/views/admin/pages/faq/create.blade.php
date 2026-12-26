@extends('admin.layouts.panel')

@section('title', 'افزودن - مدیریت سوالات متداول')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">افزودن - مدیریت سوالات متداول</h1>

    <form class="m-card m-form">
        <label>سوال
            <input type="text" name="question">
        </label>
        <label>پاسخ
            <input type="text" name="answer">
        </label>
        <button type="button" class="m-btn">ثبت</button>
        <a class="table-link" href="{{ route('admin.faq.index') }}">بازگشت</a>
    </form>
@endsection
