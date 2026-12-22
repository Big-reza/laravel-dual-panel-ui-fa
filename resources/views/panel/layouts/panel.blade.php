<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    @include('panel.partials.head')
</head>
<body class="users-panel">

    {{-- Applies the saved sidebar size before first paint, so the page does not jump --}}
    <script>
        (function () {
            var state = null;
            try { state = localStorage.getItem('usersPanelSidebarStateV2'); } catch (e) {}
            if (window.innerWidth > 1024) {
                document.body.classList.add('sidebar-' + (state || 'mini'));
            }
        })();
    </script>

    <div class="panel-shell">

        @include('panel.partials.sidebar')

        {{-- Mobile overlay --}}
        <div class="panel-overlay" data-sidebar-overlay></div>

        {{-- Main column --}}
        <div class="panel-main">
            @include('panel.partials.topbar')

            <main class="panel-content">
                @yield('content')
            </main>

            @include('panel.partials.footer')
        </div>
    </div>

    @include('panel.partials.scripts')
</body>
</html>
