@extends('admin.layouts.panel')

@section('title', 'باشگاه مشتریان')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">باشگاه مشتریان</h1>

    <a class="m-btn" href="{{ route('admin.rewards.create') }}">افزودن مورد جدید</a>

    <div class="m-card m-scroll">
        <table class="m-table">
            <thead>
                <tr><th>عنوان</th><th>امتیاز</th><th>عملیات</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td>خرید اول</td><td>۱۰۰</td>
                    <td>
                        <div class="m-actions">
                            <a class="table-link" href="{{ route('admin.rewards.edit') }}">ویرایش</a>
                            <details class="m-confirm">
                                <summary class="table-link danger">حذف</summary>
                                <button type="button" class="table-link danger">بله، حذف شود</button>
                            </details>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
