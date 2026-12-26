/* =========================================================
   Admin Panel - Verification code (OTP) page script
   Auto-advance between inputs + paste code + resend countdown
   ========================================================= */

(function () {
    'use strict';

    var otpGroup = document.querySelector('[data-otp]');
    var inputs = otpGroup ? Array.prototype.slice.call(otpGroup.querySelectorAll('.otp-input')) : [];
    var submitBtn = document.querySelector('[data-code-submit]');
    var timerText = document.querySelector('[data-timer-text]');
    var resendBtn = document.querySelector('[data-resend]');

    if (inputs.length === 0) {
        return;
    }

    var persianDigits = '۰۱۲۳۴۵۶۷۸۹';

    function toPersianDigits(value) {
        return String(value).replace(/\d/g, function (digit) {
            return persianDigits.charAt(Number(digit));
        });
    }

    function getCode() {
        return inputs.map(function (input) {
            return input.value;
        }).join('');
    }

    function updateSubmitState() {
        if (!submitBtn) {
            return;
        }
        submitBtn.disabled = getCode().length !== inputs.length;
    }

    function focusInput(index) {
        if (index >= 0 && index < inputs.length) {
            inputs[index].focus();
        }
    }

    inputs.forEach(function (input, index) {
        input.addEventListener('input', function () {
            var value = input.value.replace(/\D/g, '');
            input.value = value.slice(-1);
            input.classList.toggle('is-filled', input.value !== '');
            if (input.value !== '') {
                focusInput(index + 1);
            }
            updateSubmitState();
        });

        input.addEventListener('keydown', function (event) {
            if (event.key === 'Backspace' && input.value === '') {
                focusInput(index - 1);
            }
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                focusInput(index + 1);
            }
            if (event.key === 'ArrowRight') {
                event.preventDefault();
                focusInput(index - 1);
            }
        });

        input.addEventListener('paste', function (event) {
            event.preventDefault();
            var pasted = (event.clipboardData || window.clipboardData).getData('text');
            var digits = pasted.replace(/\D/g, '').slice(0, inputs.length).split('');
            if (digits.length === 0) {
                return;
            }
            digits.forEach(function (digit, offset) {
                var target = inputs[index + offset];
                if (target) {
                    target.value = digit;
                    target.classList.add('is-filled');
                }
            });
            focusInput(Math.min(index + digits.length, inputs.length - 1));
            updateSubmitState();
        });
    });

    if (inputs[0]) {
        inputs[0].focus();
    }

    /* ---------------- Resend countdown ---------------- */

    var remainingSeconds = 120;
    var timerId = null;

    function renderTimer() {
        if (!timerText) {
            return;
        }
        var minutes = Math.floor(remainingSeconds / 60);
        var seconds = remainingSeconds % 60;
        var formatted = toPersianDigits(
            (minutes < 10 ? '0' : '') + minutes + ':' + (seconds < 10 ? '0' : '') + seconds
        );
        timerText.innerHTML = 'ارسال مجدد کد تا <strong>' + formatted + '</strong>';
    }

    function startTimer() {
        remainingSeconds = 120;
        if (resendBtn) {
            resendBtn.hidden = true;
        }
        renderTimer();
        window.clearInterval(timerId);
        timerId = window.setInterval(function () {
            remainingSeconds -= 1;
            if (remainingSeconds <= 0) {
                window.clearInterval(timerId);
                if (timerText) {
                    timerText.textContent = 'کد جدید برای شما ارسال شد.';
                }
                if (resendBtn) {
                    resendBtn.hidden = false;
                }
                return;
            }
            renderTimer();
        }, 1000);
    }

    if (resendBtn) {
        resendBtn.addEventListener('click', function () {
            inputs.forEach(function (input) {
                input.value = '';
                input.classList.remove('is-filled');
            });
            focusInput(0);
            updateSubmitState();
            startTimer();
        });
    }

    startTimer();
    updateSubmitState();
})();
