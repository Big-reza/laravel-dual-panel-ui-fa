/* =========================================================
   Panel - Layout script
   Mobile sidebar + minimize (icons only) and close on desktop
   + submenus + user menu
   ========================================================= */

(function () {
    'use strict';

    var body = document.body;
    var sidebar = document.getElementById('panelSidebar');
    var overlay = document.querySelector('[data-sidebar-overlay]');
    var openBtn = document.querySelector('[data-sidebar-toggle]');
    var closeEls = document.querySelectorAll('[data-sidebar-close]');
    var minimizeBtn = document.querySelector('[data-sidebar-minimize]');
    var stateKey = body.classList.contains('users-panel') ? 'usersPanelSidebarStateV2' : 'adminPanelSidebarStateV2';

    function isMobile() {
        return window.innerWidth <= 1024;
    }

    function saveState(state) {
        try {
            localStorage.setItem(stateKey, state);
        } catch (e) {
            /* storage may be disabled */
        }
    }

    function applyState(state) {
        body.classList.toggle('sidebar-mini', state === 'mini');
        body.classList.toggle('sidebar-hidden', state === 'hidden');
        saveState(state);
    }

    // Desktop default is the icon rail unless the user chose otherwise
    function restoreState() {
        if (isMobile()) {
            return;
        }
        var state = null;
        try {
            state = localStorage.getItem(stateKey);
        } catch (e) {
            /* storage may be disabled */
        }
        state = state || 'mini';
        body.classList.toggle('sidebar-mini', state === 'mini');
        body.classList.toggle('sidebar-hidden', state === 'hidden');
    }

    restoreState();

    function openSidebar() {
        if (!sidebar) {
            return;
        }
        sidebar.classList.add('is-open');
        if (overlay) {
            overlay.classList.add('is-visible');
        }
        body.classList.add('sidebar-open');
    }

    function closeSidebar() {
        if (!sidebar) {
            return;
        }
        sidebar.classList.remove('is-open');
        if (overlay) {
            overlay.classList.remove('is-visible');
        }
        body.classList.remove('sidebar-open');
    }

    if (openBtn) {
        openBtn.addEventListener('click', function () {
            if (isMobile()) {
                openSidebar();
                return;
            }
            body.classList.remove('sidebar-hidden');
            saveState(body.classList.contains('sidebar-mini') ? 'mini' : 'open');
        });
    }

    closeEls.forEach(function (el) {
        el.addEventListener('click', function () {
            if (isMobile()) {
                closeSidebar();
                return;
            }
            applyState('hidden');
        });
    });

    if (minimizeBtn) {
        minimizeBtn.addEventListener('click', function () {
            if (isMobile()) {
                return;
            }
            applyState(body.classList.contains('sidebar-mini') ? 'open' : 'mini');
        });
    }

    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    window.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeSidebar();
            closeAllDropdowns();
        }
    });

    var lastWidth = window.innerWidth;

    window.addEventListener('resize', function () {
        if (window.innerWidth === lastWidth) {
            return;
        }
        lastWidth = window.innerWidth;
        hideTip();

        if (isMobile()) {
            body.classList.remove('sidebar-mini', 'sidebar-hidden');
            closeSidebar();
        } else {
            restoreState();
        }
    });

    /* ---------------- Swipe right to close (mobile) ---------------- */

    if (sidebar) {
        var startX = 0;
        var startY = 0;

        sidebar.addEventListener('touchstart', function (event) {
            startX = event.touches[0].clientX;
            startY = event.touches[0].clientY;
        }, { passive: true });

        sidebar.addEventListener('touchend', function (event) {
            var dx = event.changedTouches[0].clientX - startX;
            var dy = event.changedTouches[0].clientY - startY;
            if (isMobile() && dx > 60 && dx > Math.abs(dy)) {
                closeSidebar();
            }
        }, { passive: true });
    }

    /* ---------------- Tooltips for the icon rail ---------------- */

    var tip = document.createElement('span');
    tip.className = 'side-tip';
    tip.hidden = true;
    body.appendChild(tip);

    function hideTip() {
        tip.hidden = true;
    }

    document.querySelectorAll('.panel-sidebar .nav-link, .panel-sidebar .sidebar-profile').forEach(function (el) {
        var label = el.getAttribute('title') || el.textContent.trim();
        el.removeAttribute('title'); // Avoid a second native tooltip
        el.setAttribute('aria-label', label);

        function showTip() {
            if (isMobile() || !body.classList.contains('sidebar-mini')) {
                return;
            }
            var box = el.getBoundingClientRect();
            tip.textContent = label;
            tip.style.top = (box.top + box.height / 2) + 'px';
            tip.style.right = (window.innerWidth - box.left + 16) + 'px';
            tip.hidden = false;
        }

        el.addEventListener('mouseenter', showTip);
        el.addEventListener('focus', showTip);
        el.addEventListener('mouseleave', hideTip);
        el.addEventListener('blur', hideTip);
        el.addEventListener('click', hideTip);
    });

    // Enable width animation only after the saved state is applied
    window.setTimeout(function () {
        body.classList.add('sidebar-anim');
    }, 50);

    /* ---------------- Submenus ---------------- */
    // Opening and closing is native; only the icon rail needs to expand first
    document.querySelectorAll('.nav-item.has-submenu > summary').forEach(function (summary) {
        summary.addEventListener('click', function (event) {
            if (!isMobile() && body.classList.contains('sidebar-mini')) {
                event.preventDefault();
                applyState('open');
                summary.parentNode.open = true;
            }
        });
    });

    /* ---------------- User dropdown ---------------- */

    var dropdowns = document.querySelectorAll('[data-dropdown]');

    function closeAllDropdowns() {
        dropdowns.forEach(function (dropdown) {
            dropdown.classList.remove('is-open');
            var toggle = dropdown.querySelector('[data-dropdown-toggle]');
            if (toggle) {
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    dropdowns.forEach(function (dropdown) {
        var toggle = dropdown.querySelector('[data-dropdown-toggle]');
        if (!toggle) {
            return;
        }
        toggle.addEventListener('click', function (event) {
            event.stopPropagation();
            var isOpen = dropdown.classList.contains('is-open');
            closeAllDropdowns();
            if (!isOpen) {
                dropdown.classList.add('is-open');
                toggle.setAttribute('aria-expanded', 'true');
            }
        });
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('[data-dropdown]')) {
            closeAllDropdowns();
        }
    });

    /* ---------------- Table labels for mobile cards ---------------- */

    document.querySelectorAll('.table').forEach(function (table) {
        var heads = Array.prototype.map.call(table.querySelectorAll('thead th'), function (th) {
            return th.textContent.trim();
        });

        table.querySelectorAll('tbody tr').forEach(function (row) {
            Array.prototype.forEach.call(row.children, function (cell, index) {
                if (heads[index] && !cell.hasAttribute('data-label')) {
                    cell.setAttribute('data-label', heads[index]);
                }
            });
        });
    });

    /* ---------------- Page toast ---------------- */

    var pageToast = document.querySelector('.page-toast');
    var pageToastTimer = null;

    function showPageToast(message) {
        if (!pageToast || !message) {
            return;
        }
        pageToast.textContent = message;
        pageToast.classList.add('is-visible');
        window.clearTimeout(pageToastTimer);
        pageToastTimer = window.setTimeout(function () {
            pageToast.classList.remove('is-visible');
        }, 2200);
    }

    document.querySelectorAll('[data-toast]').forEach(function (el) {
        el.addEventListener('click', function (event) {
            if (el.tagName === 'A' && el.getAttribute('href') === '#') {
                event.preventDefault();
            }
            showPageToast(el.getAttribute('data-toast'));
        });
    });
})();
