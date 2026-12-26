@extends('admin.layouts.panel')

@section('title', 'ویرایش - مدیریت سوالات متداول')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">ویرایش - مدیریت سوالات متداول</h1>

    <form class="m-card m-form">
        <label>سوال
            <input type="text" name="question" value="ارسال چند روزه است؟">
        </label>
        <label>پاسخ
            <input type="text" name="answer" value="۲ تا ۴ روز کاری">
        </label>
        <button type="button" class="m-btn">ذخیره تغییرات</button>
        <a class="table-link" href="{{ route('admin.faq.index') }}">بازگشت</a>
    </form>
@endsection
