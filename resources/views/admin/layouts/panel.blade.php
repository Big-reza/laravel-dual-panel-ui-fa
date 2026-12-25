<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    @include('admin.partials.head')
</head>
<body class="admin-panel">

    {{-- Layout switches: CSS reads these, so the menu works without JavaScript --}}
    <input type="checkbox" class="layout-switch" id="navDrawer" tabindex="-1" aria-hidden="true">
    <input type="checkbox" class="layout-switch" id="sidebarWide" tabindex="-1" aria-hidden="true">
    <input type="checkbox" class="layout-switch" id="sidebarHidden" tabindex="-1" aria-hidden="true">

    {{-- Optional: restores the saved menu size before the menu is drawn --}}
    <script>
        try {
            ['sidebarWide', 'sidebarHidden'].forEach(function (id) {
                document.getElementById(id).checked = localStorage.getItem('adminSidebar.' + id) === '1';
            });
        } catch (e) {}
    </script>

    <div class="panel-shell">

        @include('admin.partials.sidebar')

        {{-- Mobile overlay --}}
        <label for="navDrawer" class="panel-overlay" aria-label="بستن منو"></label>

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
