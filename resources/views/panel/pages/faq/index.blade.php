@extends('panel.layouts.panel')

@section('title', 'سوالات متداول')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">سوالات متداول</h1>

    <div class="m-card m-scroll">
        <table class="m-table">
            <thead>
                <tr><th>سوال</th><th>پاسخ</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td>ارسال چند روزه است؟</td><td>۲ تا ۴ روز کاری</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
