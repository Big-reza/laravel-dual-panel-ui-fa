/* =========================================================
   Admin Panel - Sitemap script
   Search, type filter and exclude / include toggle
   ========================================================= */

(function () {
    'use strict';

    var table = document.getElementById('sitemap-table');
    if (!table) {
        return;
    }

    var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr[data-sitemap-row]'));
    var search = document.querySelector('[data-sitemap-search]');
    var typeSelect = document.querySelector('[data-sitemap-type]');
    var empty = document.querySelector('[data-sitemap-empty]');
    var counter = document.querySelector('[data-sitemap-excluded-count]');
    var toast = document.querySelector('.page-toast');
    var timer = null;

    function showToast(message) {
        if (!toast) {
            return;
        }
        toast.textContent = message;
        toast.classList.add('is-visible');
        window.clearTimeout(timer);
        timer = window.setTimeout(function () {
            toast.classList.remove('is-visible');
        }, 2200);
    }

    function apply() {
        var query = search ? search.value.trim().toLowerCase() : '';
        var type = typeSelect ? typeSelect.value : '';
        var visible = 0;

        rows.forEach(function (row) {
            var matchesQuery = !query || row.textContent.toLowerCase().indexOf(query) !== -1;
            var matchesType = !type || row.getAttribute('data-type') === type;
            var show = matchesQuery && matchesType;
            row.hidden = !show;
            if (show) {
                visible += 1;
            }
        });

        if (empty) {
            empty.hidden = visible !== 0;
        }
    }

    function updateCounter() {
        if (!counter) {
            return;
        }
        var count = rows.filter(function (row) {
            var button = row.querySelector('[data-sitemap-toggle]');
            return button && button.getAttribute('data-excluded') === '1';
        }).length;
        counter.textContent = count.toLocaleString('fa-IR');
    }

    if (search) {
        search.addEventListener('input', apply);
    }
    if (typeSelect) {
        typeSelect.addEventListener('change', apply);
    }

    rows.forEach(function (row) {
        var button = row.querySelector('[data-sitemap-toggle]');
        if (!button) {
            return;
        }

        button.addEventListener('click', function () {
            var excluded = button.getAttribute('data-excluded') !== '1';
            var state = row.querySelector('[data-sitemap-state]');
            var title = button.getAttribute('data-title') || '';

            button.setAttribute('data-excluded', excluded ? '1' : '0');
            button.textContent = excluded ? 'برگرداندن' : 'خارج کردن';

            if (state) {
                state.textContent = excluded ? 'خارج شده' : 'وارد شده';
                state.classList.toggle('badge-danger', excluded);
                state.classList.toggle('badge-success', !excluded);
            }

            updateCounter();
            showToast((excluded ? 'از نقشه سایت خارج شد: ' : 'به نقشه سایت برگشت: ') + title + ' (فقط ظاهر)');
        });
    });

    var clearButton = document.querySelector('[data-sitemap-clear]');
    if (clearButton) {
        clearButton.addEventListener('click', function () {
            showToast('کش نقشه سایت پاک شد (فقط ظاهر)');
        });
    }
})();
