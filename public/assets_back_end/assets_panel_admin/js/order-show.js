/* =========================================================
   Admin Panel - Order details script
   Status save + tracking copy helpers
   ========================================================= */

(function () {
    'use strict';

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

    var saveButton = document.querySelector('[data-order-status-save]');
    var statusSelect = document.querySelector('[data-order-status]');

    if (saveButton && statusSelect) {
        saveButton.addEventListener('click', function () {
            showToast('وضعیت سفارش به «' + statusSelect.options[statusSelect.selectedIndex].text + '» تغییر کرد (فقط ظاهر)');
        });
    }

    // Save tracking code shortcut in the side form
    var trackingSave = document.querySelectorAll('.side-inline [data-toast]');
    trackingSave.forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.preventDefault();
            showToast(button.getAttribute('data-toast'));
        });
    });
})();
