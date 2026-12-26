/* =========================================================
   Admin Panel - Products list script
   Search + status filter for the products table
   ========================================================= */

(function () {
    'use strict';

    var table = document.getElementById('products-table');
    if (!table) {
        return;
    }

    var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr'));
    var search = document.querySelector('[data-table-search="products-table"]');
    var tabs = document.querySelectorAll('[data-table-tabs="products-table"] [data-filter]');
    var empty = document.querySelector('[data-table-empty="products-table"]');
    var activeFilter = 'all';

    function apply() {
        var query = search ? search.value.trim().toLowerCase() : '';
        var visible = 0;

        rows.forEach(function (row) {
            var matchesQuery = !query || row.textContent.toLowerCase().indexOf(query) !== -1;
            var matchesFilter = activeFilter === 'all' || row.getAttribute('data-status') === activeFilter;
            var show = matchesQuery && matchesFilter;
            row.hidden = !show;
            if (show) {
                visible += 1;
            }
        });

        if (empty) {
            empty.hidden = visible !== 0;
        }
    }

    if (search) {
        search.addEventListener('input', apply);
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            activeFilter = tab.getAttribute('data-filter') || 'all';
            tabs.forEach(function (other) {
                other.classList.toggle('is-active', other === tab);
            });
            apply();
        });
    });
})();
