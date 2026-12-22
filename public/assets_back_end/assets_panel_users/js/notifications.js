// Notifications page: mark every item as read
(function () {
    'use strict';
    var button = document.querySelector('[data-read-all]');
    if (!button) { return; }
    button.addEventListener('click', function () {
        document.querySelectorAll('.notice.is-new').forEach(function (item) {
            item.classList.remove('is-new');
        });
    });
})();
