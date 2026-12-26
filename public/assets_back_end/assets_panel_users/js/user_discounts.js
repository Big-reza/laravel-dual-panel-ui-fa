/* =========================================================
   Users Panel - Discount codes script
   Copy coupon code to clipboard
   ========================================================= */

(function () {
    'use strict';

    var buttons = document.querySelectorAll('[data-copy-code]');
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

    function fallbackCopy(text) {
        var input = document.createElement('textarea');
        input.value = text;
        input.setAttribute('readonly', '');
        input.style.position = 'fixed';
        input.style.opacity = '0';
        document.body.appendChild(input);
        input.select();
        try {
            document.execCommand('copy');
        } catch (e) {
            /* copy is not available */
        }
        document.body.removeChild(input);
    }

    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            var code = button.getAttribute('data-copy-code') || '';

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(code).then(function () {
                    showToast('کد تخفیف کپی شد');
                }, function () {
                    fallbackCopy(code);
                    showToast('کد تخفیف کپی شد');
                });
            } else {
                fallbackCopy(code);
                showToast('کد تخفیف کپی شد');
            }
        });
    });
})();
