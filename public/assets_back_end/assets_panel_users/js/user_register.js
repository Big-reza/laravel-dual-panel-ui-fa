/* =========================================================
   Users Panel - Register page script
   Password visibility + strength meter + password match check
   ========================================================= */

(function () {
    'use strict';

    /* ---------------- Password visibility toggles ---------------- */

    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        var targetSelector = button.getAttribute('data-password-toggle');
        var input = targetSelector ? document.querySelector(targetSelector) : null;

        if (!input) {
            return;
        }

        button.addEventListener('click', function () {
            var isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');
            button.setAttribute('aria-label', isPassword ? 'مخفی کردن رمز عبور' : 'نمایش رمز عبور');
        });
    });

    /* ---------------- Password strength ---------------- */

    var passwordInput = document.querySelector('[data-password-input]');
    var strengthBox = document.querySelector('[data-strength]');
    var strengthText = document.querySelector('[data-strength-text]');
    var labels = ['قدرت رمز عبور', 'ضعیف', 'متوسط', 'خوب', 'قوی'];

    function calculateScore(value) {
        var score = 0;
        if (value.length >= 8) {
            score += 1;
        }
        if (/[a-z]/.test(value) && /[A-Z]/.test(value)) {
            score += 1;
        }
        if (/\d/.test(value)) {
            score += 1;
        }
        if (/[^A-Za-z0-9]/.test(value)) {
            score += 1;
        }
        if (value.length === 0) {
            score = 0;
        }
        return Math.min(score, 4);
    }

    if (passwordInput && strengthBox) {
        passwordInput.addEventListener('input', function () {
            var score = calculateScore(passwordInput.value);
            strengthBox.setAttribute('data-score', String(score));
            if (strengthText) {
                strengthText.textContent = labels[score];
            }
        });
    }

    /* ---------------- Password match hint ---------------- */

    var confirmInput = document.querySelector('[data-password-confirm]');
    var matchHint = document.querySelector('[data-match-hint]');

    function checkMatch() {
        if (!passwordInput || !confirmInput || !matchHint) {
            return;
        }

        if (confirmInput.value.length === 0) {
            matchHint.classList.remove('is-visible', 'is-error');
            matchHint.textContent = '';
            return;
        }

        var isMatch = passwordInput.value === confirmInput.value;
        matchHint.classList.add('is-visible');
        matchHint.classList.toggle('is-error', !isMatch);
        matchHint.textContent = isMatch
            ? 'رمز عبور و تکرار آن یکسان هستند.'
            : 'رمز عبور و تکرار آن یکسان نیستند.';
    }

    if (confirmInput) {
        confirmInput.addEventListener('input', checkMatch);
    }

    if (passwordInput) {
        passwordInput.addEventListener('input', checkMatch);
    }
})();
