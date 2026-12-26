/* =========================================================
   Users Panel - Returns page script
   Character counter + request form open and close
   ========================================================= */

(function () {
    'use strict';

    var form = document.querySelector('[data-return-form]');
    var note = document.querySelector('[data-return-note]');
    var count = document.querySelector('[data-return-count]');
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

    function updateCount() {
        if (note && count) {
            count.textContent = note.value.length.toLocaleString('fa-IR');
        }
    }

    if (note && count) {
        note.addEventListener('input', updateCount);
        updateCount();
    }

    var submit = document.querySelector('[data-return-submit]');
    if (submit) {
        submit.addEventListener('click', function () {
            showToast('درخواست مرجوعی ثبت شد (فقط ظاهر)');
            if (form) {
                form.open = false;
            }
            if (note) {
                note.value = '';
                updateCount();
            }
        });
    }

    var cancel = document.querySelector('[data-return-cancel]');
    if (cancel && form) {
        cancel.addEventListener('click', function () {
            form.open = false;
        });
    }
})();
