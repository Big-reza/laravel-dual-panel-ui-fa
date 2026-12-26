@extends('panel.layouts.panel')

@section('title', 'امتیازهای من')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">امتیازهای من</h1>

    <div class="m-card m-scroll">
        <table class="m-table">
            <thead>
                <tr><th>عنوان</th><th>امتیاز</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td>خرید اول</td><td>۱۰۰</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
