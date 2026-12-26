/* =========================================================
   Users Panel - Orders script
   Status filter tabs, live search and payment deadline countdown
   ========================================================= */

(function () {
    'use strict';

    /* ---------------- Filter + search ---------------- */

    var list = document.querySelector('[data-orders-list]');
    var search = document.querySelector('[data-orders-search]');
    var tabs = document.querySelectorAll('[data-orders-tabs] [data-filter]');
    var empty = document.querySelector('[data-orders-empty]');
    var activeFilter = 'all';

    function apply() {
        if (!list) {
            return;
        }
        var query = search ? search.value.trim().toLowerCase() : '';
        var cards = list.querySelectorAll('[data-order]');
        var visible = 0;

        cards.forEach(function (card) {
            var matchesQuery = !query || card.textContent.toLowerCase().indexOf(query) !== -1;
            var matchesFilter = activeFilter === 'all' || card.getAttribute('data-status') === activeFilter;
            var show = matchesQuery && matchesFilter;
            card.hidden = !show;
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

    /* ---------------- Payment deadline countdown ---------------- */

    var counters = document.querySelectorAll('[data-countdown]');
    if (!counters.length) {
        return;
    }

    // Each element keeps its own end time, so the countdown stays in sync
    var timers = [];

    function pad(num) {
        return num.toLocaleString('fa-IR', { minimumIntegerDigits: 2 });
    }

    function format(seconds) {
        var days = Math.floor(seconds / 86400);
        seconds %= 86400;
        var hours = Math.floor(seconds / 3600);
        var minutes = Math.floor((seconds % 3600) / 60);
        var secs = seconds % 60;
        var time = pad(hours) + ':' + pad(minutes) + ':' + pad(secs);

        return days > 0 ? days.toLocaleString('fa-IR') + ' روز و ' + time : time;
    }

    counters.forEach(function (el) {
        var left = parseInt(el.getAttribute('data-countdown'), 10) || 0;
        timers.push({ el: el, end: Date.now() + left * 1000 });
    });

    function tick() {
        timers.forEach(function (timer) {
            var left = Math.max(0, Math.round((timer.end - Date.now()) / 1000));
            timer.el.textContent = left > 0 ? format(left) : 'مهلت تمام شد';
        });
    }

    tick();
    window.setInterval(tick, 1000);
})();
