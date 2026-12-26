@extends('panel.layouts.panel')

@section('title', 'کیف پول')
@section('page-title', 'کیف پول')
@section('page-subtitle', 'موجودی، شارژ و تراکنش‌ها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_wallet.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">کیف پول</h1>
            <p class="page-subtitle">موجودی خود را شارژ کنید و خریدهایتان را سریع‌تر پرداخت کنید</p>
        </div>
        <span class="badge badge-users">کیف پول فعال</span>
    </div>

    {{-- Summary --}}
    <div class="stats-grid wallet-stats">
        <div class="stat-card">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="6" width="18" height="13" rx="2"/>
                    <path d="M16 12h5"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>موجودی فعلی</small>
                <strong data-wallet-balance>۴۵۰٬۰۰۰ تومان</strong>
            </span>
        </div>
        <div class="stat-card">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 4v16M6 10l6-6 6 6"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>شارژ این ماه</small>
                <strong>۵۰۰٬۰۰۰ تومان</strong>
                <span>۱ تراکنش</span>
            </span>
        </div>
        <div class="stat-card">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"/>
                    <path d="M3 6h18M16 10a4 4 0 0 1-8 0"/>
                </svg>
            </span>
            <span class="stat-meta">
                <small>خرید با کیف پول</small>
                <strong>۱٬۲۵۰٬۰۰۰ تومان</strong>
                <span>۲ خرید</span>
            </span>
        </div>
    </div>

    {{-- Charge --}}
    <section class="card form-card wallet-charge">
        <header class="card-head">
            <h2>افزایش موجودی</h2>
            <span class="badge badge-admin-soft">پرداخت آنلاین</span>
        </header>

        <div class="charge-row">
            <span class="charge-label">مبلغ را انتخاب کنید:</span>
            <div class="amount-chips" data-amount-chips>
                <button type="button" class="amount-chip" data-amount="100000">۱۰۰٬۰۰۰ تومان</button>
                <button type="button" class="amount-chip" data-amount="200000">۲۰۰٬۰۰۰ تومان</button>
                <button type="button" class="amount-chip is-active" data-amount="500000">۵۰۰٬۰۰۰ تومان</button>
                <button type="button" class="amount-chip" data-amount="1000000">۱٬۰۰۰٬۰۰۰ تومان</button>
            </div>
        </div>

        <div class="charge-row charge-pay">
            <div class="form-group">
                <label class="form-label" for="wallet-amount">مبلغ دلخواه (تومان)</label>
                <input type="number" class="form-input" id="wallet-amount" value="500000" min="10000" step="10000" dir="ltr" data-wallet-amount>
                <span class="form-hint">حداقل مبلغ شارژ ۱۰٬۰۰۰ تومان است.</span>
            </div>
            <button type="button" class="btn btn-primary" data-wallet-pay>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="6" width="18" height="13" rx="2"/>
                    <path d="M3 10h18"/>
                </svg>
                پرداخت آنلاین
            </button>
        </div>
    </section>

    {{-- Transactions --}}
    <section class="card">
        <header class="card-head">
            <h2>تراکنش‌ها</h2>
            <div class="toolbar">
                <input type="search" class="toolbar-search" placeholder="جستجوی تراکنش..." aria-label="جستجوی تراکنش" data-wallet-search>
            </div>
        </header>

        <div class="toolbar wallet-filters">
            <div class="filter-tabs" data-wallet-tabs>
                <button type="button" class="filter-tab is-active" data-filter="all">همه</button>
                <button type="button" class="filter-tab" data-filter="in">واریز</button>
                <button type="button" class="filter-tab" data-filter="out">برداشت</button>
            </div>
            <span class="badge badge-users">۵ تراکنش</span>
        </div>

        <div class="table-wrap">
            <table class="table" id="wallet-table">
                <thead>
                    <tr>
                        <th>شرح</th>
                        <th>تاریخ</th>
                        <th>مبلغ</th>
                        <th>وضعیت</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        // Sample transactions for the appearance only
                        $transactions = [
                            ['title' => 'شارژ کیف پول', 'date' => '۱۴۰۵/۰۹/۲۸', 'amount' => '+۵۰۰٬۰۰۰ تومان', 'type' => 'in'],
                            ['title' => 'خرید سفارش #۱۰۲۴', 'date' => '۱۴۰۵/۰۹/۲۰', 'amount' => '−۲٬۲۵۵٬۰۰۰ تومان', 'type' => 'out'],
                            ['title' => 'بازگشت مبلغ مرجوعی', 'date' => '۱۴۰۵/۰۹/۱۵', 'amount' => '+۷۹۰٬۰۰۰ تومان', 'type' => 'in'],
                            ['title' => 'شارژ کیف پول', 'date' => '۱۴۰۵/۰۹/۱۰', 'amount' => '+۱٬۰۰۰٬۰۰۰ تومان', 'type' => 'in'],
                            ['title' => 'خرید سفارش #۱۰۲۳', 'date' => '۱۴۰۵/۰۹/۰۵', 'amount' => '−۷۹۰٬۰۰۰ تومان', 'type' => 'out'],
                        ];
                    @endphp

                    @foreach ($transactions as $tx)
                        <tr data-wallet-row data-type="{{ $tx['type'] }}">
                            <td data-label="شرح">{{ $tx['title'] }}</td>
                            <td data-label="تاریخ">{{ $tx['date'] }}</td>
                            <td data-label="مبلغ"><b class="tx-amount {{ $tx['type'] }}">{{ $tx['amount'] }}</b></td>
                            <td data-label="وضعیت"><span class="badge badge-success">موفق</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="empty-state" data-wallet-empty hidden>
            <span class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="M20 20l-3.5-3.5"/>
                </svg>
            </span>
            <strong>تراکنشی پیدا نشد</strong>
            <span>عبارت جستجو یا فیلتر را تغییر دهید.</span>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/user_wallet.js') }}" defer></script>
@endpush
