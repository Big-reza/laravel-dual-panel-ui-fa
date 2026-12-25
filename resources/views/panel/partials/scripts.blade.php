    {{-- Shared users panel script --}}
    <script src="{{ asset('assets_back_end/assets_panel_users/js/panel.js') }}?v={{ @filemtime(public_path('assets_back_end/assets_panel_users/js/panel.js')) }}" defer></script>

    {{-- Page specific scripts --}}
    @stack('scripts')
