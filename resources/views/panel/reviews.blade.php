@extends('panel.layouts.panel')

@section('title', 'نظرات من')
@section('page-title', 'نظرات من')
@section('page-subtitle', 'امتیاز و نظر شما دربارهٔ محصولات')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/blocks.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/reviews.css') }}">
@endpush

@section('content')
    @foreach ([['هدفون بی‌سیم', 5, 'کیفیت صدا عالی بود.', 'تأیید شده'], ['ساعت هوشمند', 3, 'باتری می‌توانست بهتر باشد.', 'در انتظار بررسی']] as [$product, $stars, $text, $status])
        <div class="box">
            <h2>{{ $product }}</h2>
            <div class="stars" aria-label="امتیاز {{ $stars }} از ۵">{{ str_repeat('★', $stars) }}{{ str_repeat('☆', 5 - $stars) }}</div>
            <p>{{ $text }}</p>
            <span class="muted">{{ $status }}</span>
        </div>
    @endforeach
@endsection
