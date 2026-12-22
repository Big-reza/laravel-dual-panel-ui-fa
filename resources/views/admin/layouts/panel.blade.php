<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    @include('admin.partials.head')
</head>
<body class="admin-panel">

    {{-- Applies the saved sidebar size before first paint, so the page does not jump --}}
    <script>
        (function () {
            var state = null;
            try { state = localStorage.getItem('adminPanelSidebarStateV2'); } catch (e) {}
            if (window.innerWidth > 1024) {
                document.body.classList.add('sidebar-' + (state || 'mini'));
            }
        })();
    </script>

    <div class="panel-shell">

        @include('admin.partials.sidebar')

        {{-- Mobile overlay --}}
        <div class="panel-overlay" data-sidebar-overlay></div>

        {{-- Main column --}}
        <div class="panel-main">
            @include('admin.partials.topbar')

            <main class="panel-content">
                @yield('content')
            </main>

            @include('admin.partials.footer')
        </div>
    </div>

    @include('admin.partials.scripts')
</body>
</html>
