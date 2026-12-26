/* =========================================================
   Users Panel - Login page script
   Show / hide password
   ========================================================= */

(function () {
    'use strict';

    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        var targetSelector = button.getAttribute('data-password-toggle');
        var input = targetSelector ? document.querySelector(targetSelector) : null;

        if (!input) {
            return;
        }

        button.addEventListener('click', function () {
            var isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');
            button.classList.toggle('is-visible', isPassword);
            button.setAttribute('aria-label', isPassword ? 'مخفی کردن رمز عبور' : 'نمایش رمز عبور');
        });
    });
})();
