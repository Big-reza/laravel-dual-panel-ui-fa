/* =========================================================
   Admin Panel - Tickets script
   List: search + status filter. Detail: append a sample reply.
   ========================================================= */

(function () {
    'use strict';

    /* ---------------- Ticket table: search + filter ---------------- */

    var table = document.getElementById('admin-tickets-table');
    var search = document.querySelector('[data-admin-tickets-search]');
    var tabs = document.querySelectorAll('[data-admin-tickets-tabs] [data-filter]');
    var empty = document.querySelector('[data-admin-tickets-empty]');
    var activeFilter = 'all';

    function apply() {
        if (!table) {
            return;
        }
        var query = search ? search.value.trim().toLowerCase() : '';
        var rows = table.querySelectorAll('tbody tr');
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

    /* ---------------- Ticket detail: append reply ---------------- */

    var thread = document.querySelector('[data-thread]');
    var replyForm = document.querySelector('[data-reply-form]');

    if (thread && replyForm) {
        replyForm.addEventListener('submit', function (event) {
            event.preventDefault();

            var input = replyForm.querySelector('textarea');
            var text = input ? input.value.trim() : '';
            if (!text) {
                return;
            }

            // One staff bubble built from the reply text
            var item = document.createElement('div');
            item.className = 'thread-msg is-staff';

            var bubble = document.createElement('div');
            bubble.className = 'msg-bubble';
            bubble.textContent = text;

            var meta = document.createElement('div');
            meta.className = 'msg-meta';
            meta.innerHTML = '<span class="msg-author">پشتیبانی فروشگاه</span><span>همین حالا</span>';

            item.appendChild(bubble);
            item.appendChild(meta);
            thread.appendChild(item);

            input.value = '';
            thread.scrollTop = thread.scrollHeight;
        });
    }
})();
