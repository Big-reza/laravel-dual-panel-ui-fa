@extends('panel.layouts.panel')

@section('title', 'نظرات من')
@section('page-title', 'نظرات من')
@section('page-subtitle', 'نظرها و امتیازهای شما درباره محصولات و مطالب')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_reviews.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">نظرات من</h1>
            <p class="page-subtitle">نظرها و امتیازهای شما درباره محصولات و مطالب</p>
        </div>
        <span class="badge badge-users">۴ نظر</span>
    </div>

    @php
        // Sample reviews for the appearance only
        $reviews = [
            [
                'type' => 'product', 'title' => 'هدفون بی‌سیم ضد نویز مدل Pro', 'date' => '۱۴۰۵/۰۹/۲۵',
                'status' => 'منتشر شده', 'status_class' => 'badge-success', 'stars' => 5,
                'body' => 'کیفیت صدا و نویزکنسلینگ واقعاً عالیه. بعد از دو هفته استفاده روزانه هیچ مشکلی نداشتم و باتری هم تا دو روز کامل دوام میاره.',
            ],
            [
                'type' => 'product', 'title' => 'ساعت هوشمند ورزشی', 'date' => '۱۴۰۵/۰۹/۱۸',
                'status' => 'در انتظار تأیید', 'status_class' => 'badge-warning', 'stars' => 3,
                'body' => 'باتری می‌توانست بهتر باشد. با روشن بودن مداوم سنسور ضربان قلب حدود یک روز شارژ نگه می‌دارد.',
            ],
            [
                'type' => 'post', 'title' => 'راهنمای کامل خرید هدفون بی‌سیم', 'date' => '۱۴۰۵/۰۹/۱۲',
                'status' => 'پاسخ مدیر', 'status_class' => 'badge-users', 'stars' => 0,
                'body' => 'خیلی مفید بود، مخصوصاً بخش مقایسه نویزکنسلینگ فعال و غیرفعال کمک کرد انتخاب درستی داشته باشم.',
                'reply' => 'ممنون از نظر خوب شما. خوشحالیم که مقاله برایتان مفید بوده است.',
            ],
            [
                'type' => 'post', 'title' => '۵ ویژگی مهم ساعت هوشمند', 'date' => '۱۴۰۵/۰۹/۰۴',
                'status' => 'منتشر شده', 'status_class' => 'badge-success', 'stars' => 0,
                'body' => 'مقاله کوتاه و کاربردی بود. اگر بخش مقایسه باتری هم اضافه شود کامل‌تر می‌شود.',
            ],
        ];
    @endphp

    <section class="card reviews-card">
        <header class="card-head">
            <h2>همه نظرها</h2>
            <div class="filter-tabs" data-reviews-tabs>
                <button type="button" class="filter-tab is-active" data-filter="all">همه</button>
                <button type="button" class="filter-tab" data-filter="product">نظرات محصولات</button>
                <button type="button" class="filter-tab" data-filter="post">نظرات مطالب</button>
            </div>
        </header>

        <div class="review-list" data-reviews-list>
            @foreach ($reviews as $review)
                <article class="review-card" data-review data-type="{{ $review['type'] }}">
                    <header class="review-head">
                        <span class="review-thumb {{ $review['type'] === 'post' ? 'is-post' : '' }}">
                            @if ($review['type'] === 'post')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H9l-5 4V5z"/>
                                    <path d="M8 8h8M8 12h5"/>
                                </svg>
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                                    <path d="M3.3 7L12 12l8.7-5M12 22V12"/>
                                </svg>
                            @endif
                        </span>

                        <div class="review-title">
                            <strong>{{ $review['title'] }}</strong>
                            <small>{{ $review['type'] === 'post' ? 'نظر مطلب' : 'نظر محصول' }} · {{ $review['date'] }}</small>
                        </div>

                        <span class="badge {{ $review['status_class'] }}">{{ $review['status'] }}</span>
                    </header>

                    @if ($review['stars'] > 0)
                        <div class="stars" aria-label="امتیاز {{ $review['stars'] }} از ۵">
                            {{ str_repeat('★', $review['stars']) }}{{ str_repeat('☆', 5 - $review['stars']) }}
                        </div>
                    @endif

                    <p class="review-body">{{ $review['body'] }}</p>

                    @if (! empty($review['reply']))
                        <div class="review-reply">
                            <span class="review-reply-title">پاسخ مدیر:</span>
                            <p>{{ $review['reply'] }}</p>
                        </div>
                    @endif

                    <footer class="review-actions">
                        <button type="button" class="table-link" data-toast="{{ $review['type'] === 'post' ? 'مشاهده مطلب (فقط ظاهر)' : 'مشاهده محصول (فقط ظاهر)' }}">مشاهده</button>
                        <button type="button" class="table-link danger" data-review-remove>حذف نظر</button>
                    </footer>
                </article>
            @endforeach
        </div>

        <div class="empty-state reviews-empty" data-reviews-empty hidden>
            <span class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
            </span>
            <strong>نظری در این بخش نیست</strong>
            <span>پس از ثبت نظر، در این صفحه نمایش داده می‌شود.</span>
        </div>
    </section>

    <div class="page-toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_users/js/user_reviews.js') }}" defer></script>
@endpush
