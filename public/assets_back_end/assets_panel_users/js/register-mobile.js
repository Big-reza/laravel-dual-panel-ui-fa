/* =========================================================
   Users Panel - Register with mobile (phone step) script
   Clean phone number + simple check + go to register code page
   ========================================================= */

(function () {
    'use strict';

    var mobileInput = document.querySelector('[data-register-mobile-input]');
    var submitBtn = document.querySelector('[data-register-mobile-submit]');
    var errorBox = document.querySelector('[data-register-mobile-error]');

    if (!mobileInput || !submitBtn) {
        return;
    }

    var persianDigits = '۰۱۲۳۴۵۶۷۸۹';
    var arabicDigits = '٠١٢٣٤٥٦٧٨٩';

    function toEnglishDigits(value) {
        return value.replace(/[۰-۹]/g, function (digit) {
            return String(persianDigits.indexOf(digit));
        }).replace(/[٠-٩]/g, function (digit) {
            return String(arabicDigits.indexOf(digit));
        });
    }

    function normalizeMobile(value) {
        var digits = toEnglishDigits(value).replace(/\D/g, '');
        if (digits.length === 10 && digits.charAt(0) === '9') {
            digits = '0' + digits;
        }
        if (digits.indexOf('98') === 0 && digits.length === 12) {
            digits = '0' + digits.slice(2);
        }
        return digits.slice(0, 11);
    }

    function showError(show) {
        if (!errorBox) {
            return;
        }
        errorBox.classList.toggle('is-visible', show);
    }

    mobileInput.addEventListener('input', function () {
        mobileInput.value = normalizeMobile(mobileInput.value);
        showError(false);
    });

    submitBtn.addEventListener('click', function () {
        var mobile = normalizeMobile(mobileInput.value);
        mobileInput.value = mobile;

        if (!/^09\d{9}$/.test(mobile)) {
            showError(true);
            mobileInput.focus();
            return;
        }

        showError(false);
        var nextUrl = submitBtn.getAttribute('data-next-url');
        if (nextUrl) {
            window.location.href = nextUrl;
        }
    });
})();
