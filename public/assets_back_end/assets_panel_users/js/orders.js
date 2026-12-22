/* =========================================================
   Users Panel - Orders list script
   Search filter for the orders table
   ========================================================= */

(function () {
    'use strict';

    var table = document.getElementById('panel-orders-table');
    if (!table) {
        return;
    }

    var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr'));
    var search = document.querySelector('[data-table-search="panel-orders-table"]');
    var empty = document.querySelector('[data-table-empty="panel-orders-table"]');

    function apply() {
        var query = search ? search.value.trim().toLowerCase() : '';
        var visible = 0;

        rows.forEach(function (row) {
            var show = !query || row.textContent.toLowerCase().indexOf(query) !== -1;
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
})();
