    {{-- Shared admin panel script --}}
    <script src="{{ asset('assets_back_end/assets_panel_admin/js/admin_panel.js') }}?v={{ @filemtime(public_path('assets_back_end/assets_panel_admin/js/admin_panel.js')) }}" defer></script>

    {{-- Page specific scripts --}}
    @stack('scripts')
