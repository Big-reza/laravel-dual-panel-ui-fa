@extends('admin.layouts.panel')

@section('title', 'گفتگو با کاربران')
@section('page-title', 'گفتگو با کاربران')
@section('page-subtitle', 'پیام‌ها و پاسخ پشتیبانی')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_admin/css/admin_chat.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_chat.js') }}" defer></script>
@endpush

@section('content')
    {{-- Demo data: replace with database results --}}
    @php
        $people = [
            1 => ['name' => 'سارا احمدی', 'last' => 'وضعیت سفارش'],
            2 => ['name' => 'علی رضایی', 'last' => 'سؤال دربارهٔ محصول'],
            3 => ['name' => 'مریم کریمی', 'last' => 'درخواست مرجوعی'],
        ];
        $current = (int) request('c', 1);
        $current = isset($people[$current]) ? $current : 1;
        // Oldest first, as they come from the database
        $messages = [
            ['mine' => false, 'text' => 'سلام، وقتتان بخیر', 'time' => '۱۰:۱۲'],
            ['mine' => true, 'text' => 'سلام، بفرمایید. چطور می‌توانم کمک کنم؟', 'time' => '۱۰:۱۴'],
            ['mine' => false, 'text' => 'می‌خواستم وضعیت سفارشم را بدانم.', 'time' => '۱۰:۱۵'],
        ];
    @endphp

    <div class="chat {{ request()->has('c') ? 'is-open' : '' }}">
        <nav class="chat-list" aria-label="گفتگوها">
            @foreach ($people as $id => $person)
                <a href="{{ route('admin.contacts', ['c' => $id]) }}" class="chat-contact {{ $id === $current ? 'is-active' : '' }}">
                    <span class="chat-avatar">{{ mb_substr($person['name'], 0, 1) }}</span>
                    <span class="chat-info"><strong>{{ $person['name'] }}</strong><span>{{ $person['last'] }}</span></span>
                </a>
            @endforeach
        </nav>

        <section class="chat-thread">
            <header class="chat-head">
                <a href="{{ route('admin.contacts') }}" class="chat-back" aria-label="بازگشت">›</a>
                <span class="chat-avatar">{{ mb_substr($people[$current]['name'], 0, 1) }}</span>
                <span class="chat-info"><strong>{{ $people[$current]['name'] }}</strong><span>کاربر فروشگاه</span></span>
            </header>
            <div class="chat-body">
                @foreach (array_reverse($messages) as $message)
                    <div class="bubble {{ $message['mine'] ? 'is-mine' : '' }}">{{ $message['text'] }}<small>{{ $message['time'] }}</small></div>
                @endforeach
            </div>
            {{-- UI only: change to a POST form with @csrf when the backend is ready --}}
            <div class="chat-form">
                <details class="emoji">
                    <summary class="chat-tool" aria-label="ایموجی">😊</summary>
                    <div class="emoji-list">
                        @foreach (['😀', '😂', '😊', '😍', '😉', '😎', '🤔', '😢', '😡', '👍', '👎', '🙏', '👏', '🌹', '❤️', '🎉', '✅', '📦'] as $emoji)
                            <button type="button" data-emoji>{{ $emoji }}</button>
                        @endforeach
                    </div>
                </details>
                <button type="button" class="chat-tool" aria-label="ارسال فایل" title="ارسال فایل">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11l-9 9a6 6 0 0 1-8-8l9-9a4 4 0 0 1 6 6l-9 9a2 2 0 0 1-3-3l8-8"/></svg>
                </button>
                <textarea class="form-input" rows="1" name="message" placeholder="پیام خود را بنویسید…"></textarea>
                <button type="button" class="btn btn-primary">ارسال</button>
            </div>
        </section>
    </div>
@endsection
