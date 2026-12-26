/* =========================================================
   Users Panel - Notifications script
   Mark all / single as read and filter unread items
   ========================================================= */

(function () {
    'use strict';

    var list = document.querySelector('[data-notif-list]');
    if (!list) {
        return;
    }

    var rows = Array.prototype.slice.call(list.querySelectorAll('[data-notif-row]'));
    var empty = document.querySelector('[data-notif-empty]');
    var counter = document.querySelector('[data-notif-unread]');
    var tabs = document.querySelectorAll('[data-notif-tabs] [data-filter]');
    var readAll = document.querySelector('[data-read-all]');
    var toast = document.querySelector('.page-toast');
    var timer = null;
    var activeFilter = 'all';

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
        var visible = 0;

        rows.forEach(function (row) {
            var unread = row.getAttribute('data-read') === '0';
            var show = activeFilter === 'all' || unread;
            row.hidden = !show;
            if (show) {
                visible += 1;
            }
        });

        if (empty) {
            empty.hidden = visible !== 0;
        }
    }

    function refresh() {
        var unreadCount = rows.filter(function (row) {
            return row.getAttribute('data-read') === '0';
        }).length;

        if (counter) {
            counter.textContent = unreadCount.toLocaleString('fa-IR');
        }
        apply();
    }

    function markRead(row) {
        row.setAttribute('data-read', '1');
        row.classList.remove('is-unread');
        var button = row.querySelector('[data-notif-mark]');
        if (button) {
            button.hidden = true;
        }
    }

    rows.forEach(function (row) {
        var button = row.querySelector('[data-notif-mark]');
        if (button) {
            button.addEventListener('click', function () {
                markRead(row);
                refresh();
            });
        }
    });

    if (readAll) {
        readAll.addEventListener('click', function () {
            rows.forEach(markRead);
            refresh();
            showToast('همه اعلان‌ها خوانده شد');
        });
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

    refresh();
})();
