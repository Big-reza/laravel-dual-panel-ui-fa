@extends('admin.layouts.panel')

@section('title', 'مدیریت سوالات متداول')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_modules.css') }}">
@endpush

@section('content')
    <h1 class="m-title">مدیریت سوالات متداول</h1>

    <a class="m-btn" href="{{ route('admin.faq.create') }}">افزودن مورد جدید</a>

    <div class="m-card m-scroll">
        <table class="m-table">
            <thead>
                <tr><th>سوال</th><th>پاسخ</th><th>عملیات</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td>ارسال چند روزه است؟</td><td>۲ تا ۴ روز کاری</td>
                    <td>
                        <div class="m-actions">
                            <a class="table-link" href="{{ route('admin.faq.edit') }}">ویرایش</a>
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
