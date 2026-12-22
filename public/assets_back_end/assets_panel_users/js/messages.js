/* =========================================================
   Users Panel - Messages page script
   Select a message, mark it as read and update the badge
   ========================================================= */

(function () {
    'use strict';

    var items = document.querySelectorAll('[data-message]');
    if (!items.length) {
        return;
    }

    var card = document.querySelector('.messages-card');
    var badge = card ? card.querySelector('.card-head .badge') : null;
    var persianDigits = '۰۱۲۳۴۵۶۷۸۹';

    function toPersian(value) {
        return String(value).replace(/\d/g, function (digit) {
            return persianDigits[Number(digit)];
        });
    }

    function updateBadge() {
        if (!badge) {
            return;
        }
        var unread = document.querySelectorAll('[data-message].is-unread').length;
        badge.textContent = unread > 0 ? toPersian(unread) + ' خوانده‌نشده' : 'همه خوانده شده';
    }

    items.forEach(function (item) {
        item.addEventListener('click', function () {
            items.forEach(function (other) {
                other.classList.remove('is-active');
            });
            item.classList.add('is-active');
            item.classList.remove('is-unread');
            updateBadge();
        });
    });
})();
