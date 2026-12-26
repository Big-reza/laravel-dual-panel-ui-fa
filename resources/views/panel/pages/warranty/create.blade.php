@extends('panel.layouts.panel')

@section('title', 'افزودن - گارانتی من')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">افزودن - گارانتی من</h1>

    <form class="m-card m-form">
        <label>محصول
            <input type="text" name="product">
        </label>
        <label>شماره سریال
            <input type="text" name="serial">
        </label>
        <button type="button" class="m-btn">ثبت</button>
        <a class="table-link" href="{{ route('panel.warranty.index') }}">بازگشت</a>
    </form>
@endsection
