/* =========================================================
   Admin Panel - First-time setup wizard script
   Step navigation + progress bar + password visibility
   ========================================================= */

(function () {
    'use strict';

    var wizard = document.querySelector('[data-setup-wizard]');

    if (!wizard) {
        return;
    }

    var panels = Array.prototype.slice.call(wizard.querySelectorAll('[data-setup-panel]'));
    var indicators = Array.prototype.slice.call(wizard.querySelectorAll('[data-setup-indicator]'));
    var progress = wizard.querySelector('[data-setup-progress]');
    var counter = wizard.querySelector('[data-setup-counter]');
    var totalSteps = panels.length;
    var currentStep = 1;
    var persianDigits = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

    function toPersianNumber(value) {
        return String(value).replace(/\d/g, function (digit) {
            return persianDigits[Number(digit)];
        });
    }

    function renderStep(step) {
        currentStep = Math.min(Math.max(step, 1), totalSteps);

        panels.forEach(function (panel) {
            var panelStep = Number(panel.getAttribute('data-setup-panel'));
            panel.classList.toggle('is-active', panelStep === currentStep);
        });

        indicators.forEach(function (indicator) {
            var indicatorStep = Number(indicator.getAttribute('data-setup-indicator'));
            indicator.classList.toggle('is-active', indicatorStep === currentStep);
            indicator.classList.toggle('is-done', indicatorStep < currentStep);
        });

        if (progress) {
            progress.style.width = ((currentStep / totalSteps) * 100) + '%';
        }

        if (counter) {
            counter.textContent = 'مرحله ' + toPersianNumber(currentStep) + ' از ' + toPersianNumber(totalSteps);
        }

        var activePanel = panels[currentStep - 1];
        var firstField = activePanel ? activePanel.querySelector('input') : null;

        if (firstField && currentStep > 1 && currentStep < totalSteps) {
            firstField.focus();
        }
    }

    wizard.addEventListener('click', function (event) {
        if (event.target.closest('[data-setup-next]')) {
            renderStep(currentStep + 1);
            return;
        }

        if (event.target.closest('[data-setup-back]')) {
            renderStep(currentStep - 1);
        }
    });

    /* Password visibility toggles */

    wizard.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        var targetSelector = button.getAttribute('data-password-toggle');
        var input = targetSelector ? wizard.querySelector(targetSelector) : null;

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

    renderStep(1);
})();
