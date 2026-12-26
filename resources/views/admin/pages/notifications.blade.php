@extends('admin.layouts.panel')

@section('title', 'ارسال اعلان')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">ارسال اعلان</h1>

    <form class="m-card m-form">
        <label>عنوان<input type="text" name="title"></label>
        <label>گیرندگان
            <select name="audience"><option>همه کاربران</option><option>خریداران</option></select>
        </label>
        <label class="m-wide">متن اعلان<textarea name="message" rows="4"></textarea></label>
        <button type="button" class="m-btn">ارسال</button>
    </form>
@endsection
