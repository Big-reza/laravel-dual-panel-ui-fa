/* =========================================================
   Admin Panel - Blog script
   Posts table filter, character counter, tone picker, tag chips
   ========================================================= */

(function () {
    'use strict';

    /* ---------------- Posts table: search + status filter ---------------- */

    var table = document.getElementById('blog-posts-table');
    var search = document.querySelector('[data-blog-search]');
    var tabs = document.querySelectorAll('[data-blog-tabs] [data-filter]');
    var empty = document.querySelector('[data-blog-empty]');
    var activeFilter = 'all';

    function applyTable() {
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
        search.addEventListener('input', applyTable);
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            activeFilter = tab.getAttribute('data-filter') || 'all';
            tabs.forEach(function (other) {
                other.classList.toggle('is-active', other === tab);
            });
            applyTable();
        });
    });

    /* ---------------- Excerpt character counter ---------------- */

    var excerpt = document.querySelector('[data-char-input]');
    var counter = document.querySelector('[data-char-count]');
    var limit = 160;

    if (excerpt && counter) {
        var updateCount = function () {
            var length = excerpt.value.length;
            counter.textContent = length.toLocaleString('fa-IR') + ' / ' + limit.toLocaleString('fa-IR');
            counter.classList.toggle('is-over', length > limit);
        };

        excerpt.addEventListener('input', updateCount);
        updateCount();
    }

    /* ---------------- Cover tone picker ---------------- */

    var toneButtons = document.querySelectorAll('[data-tone-picker] button');

    toneButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            toneButtons.forEach(function (other) {
                other.classList.toggle('is-active', other === button);
            });
        });
    });

    /* ---------------- Tag chips ---------------- */

    var chips = document.querySelectorAll('.tag-chip');

    chips.forEach(function (chip) {
        var remove = chip.querySelector('button');
        if (!remove) {
            return;
        }
        remove.addEventListener('click', function () {
            chip.remove();
        });
    });

    /* ---------------- Comments moderation tabs ---------------- */

    var commentTabs = document.querySelectorAll('[data-comment-tabs] [data-filter]');
    var commentRows = document.querySelectorAll('[data-comment-row]');

    commentTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            var filter = tab.getAttribute('data-filter');

            commentTabs.forEach(function (other) {
                other.classList.toggle('is-active', other === tab);
            });

            commentRows.forEach(function (row) {
                row.hidden = filter !== 'all' && row.getAttribute('data-status') !== filter;
            });
        });
    });
})();
