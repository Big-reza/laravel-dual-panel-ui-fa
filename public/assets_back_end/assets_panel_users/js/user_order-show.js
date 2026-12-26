/* =========================================================
   Users Panel - Order details script
   Copy tracking code to clipboard with a short toast
   ========================================================= */

(function () {
    'use strict';

    var copyButton = document.querySelector('[data-copy-tracking]');
    var code = document.querySelector('[data-tracking-code]');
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

    if (copyButton && code) {
        copyButton.addEventListener('click', function () {
            var text = code.textContent.trim();

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(function () {
                    showToast('کد رهگیری کپی شد');
                }, function () {
                    fallbackCopy(text);
                    showToast('کد رهگیری کپی شد');
                });
            } else {
                fallbackCopy(text);
                showToast('کد رهگیری کپی شد');
            }
        });
    }
})();
