/* =========================================================
   Panel - optional helpers
   The menu and dropdowns work with CSS/HTML only; this file adds comfort.
   ========================================================= */
(function () {
    'use strict';

    // Remember the desktop menu size between pages
    ['sidebarWide', 'sidebarHidden'].forEach(function (id) {
        var box = document.getElementById(id);
        if (box) {
            box.addEventListener('change', function () {
                try { localStorage.setItem('adminSidebar.' + id, box.checked ? '1' : '0'); } catch (e) {}
            });
        }
    });

    // Sidebar submenus: opening/closing is native (<details>). These are extras only.
    var groups = document.querySelectorAll('.sidebar-nav details');
    var wide = document.getElementById('sidebarWide');
    var desktop = window.matchMedia('(min-width: 1025px)');
    function isRail() { return desktop.matches && !!wide && !wide.checked; }
    function closeGroups(keep) {
        groups.forEach(function (g) { if (g !== keep) { g.open = false; } });
    }
    // Open the current section, except in the small menu where it would float over the page
    function syncGroups() {
        groups.forEach(function (g) { g.open = !isRail() && g.hasAttribute('data-current'); });
    }
    syncGroups();
    if (wide) { wide.addEventListener('change', syncGroups); }
    desktop.addEventListener('change', syncGroups);
    var nav = document.querySelector('.sidebar-nav');
    if (nav) { nav.addEventListener('scroll', function () { if (isRail()) { closeGroups(null); } }); }

    // Keyboard: Enter/Space presses a menu button, Escape closes what is open
    document.addEventListener('keydown', function (event) {
        var el = event.target;
        if ((event.key === 'Enter' || event.key === ' ') && el.matches('label[role="button"]')) {
            event.preventDefault();
            el.click();
        }
        if (event.key === 'Escape') {
            var drawer = document.getElementById('navDrawer');
            if (drawer) { drawer.checked = false; }
            closeDropdowns(null);
            if (isRail()) { closeGroups(null); }
        }
    });

    // Click outside closes the top bar dropdowns
    function closeDropdowns(keep) {
        document.querySelectorAll('details[data-dropdown]').forEach(function (d) {
            if (d !== keep) { d.open = false; }
        });
    }
    document.addEventListener('click', function (event) {
        closeDropdowns(event.target.closest('details[data-dropdown]'));
        if (isRail()) { closeGroups(event.target.closest('.sidebar-nav details')); }
    });

    // Column names for the stacked tables on phones
    document.querySelectorAll('.table').forEach(function (table) {
        var heads = Array.prototype.map.call(table.querySelectorAll('thead th'), function (th) {
            return th.textContent.trim();
        });
        table.querySelectorAll('tbody tr').forEach(function (row) {
            Array.prototype.forEach.call(row.children, function (cell, i) {
                if (heads[i] && !cell.hasAttribute('data-label')) { cell.setAttribute('data-label', heads[i]); }
            });
        });
    });

    // Short message for buttons that have no back-end yet
    var toast = document.querySelector('.page-toast');
    var timer = null;
    document.querySelectorAll('[data-toast]').forEach(function (el) {
        el.addEventListener('click', function (event) {
            if (el.getAttribute('href') === '#') { event.preventDefault(); }
            if (!toast) { return; }
            toast.textContent = el.getAttribute('data-toast');
            toast.classList.add('is-visible');
            clearTimeout(timer);
            timer = setTimeout(function () { toast.classList.remove('is-visible'); }, 2200);
        });
    });
})();
