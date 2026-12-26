@extends('panel.layouts.panel')

@section('title', 'پرسش‌های من')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">پرسش‌های من</h1>

    <div class="m-card m-scroll">
        <table class="m-table">
            <thead><tr><th>محصول</th><th>پرسش</th><th>پاسخ فروشگاه</th></tr></thead>
            <tbody>
                <tr><td>هدفون بی‌سیم</td><td>گارانتی دارد؟</td><td>بله، ۱۸ ماه</td></tr>
            </tbody>
        </table>
    </div>
@endsection
