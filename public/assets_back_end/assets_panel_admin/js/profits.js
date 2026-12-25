/* =========================================================
   Admin Panel - Profit report script
   Period tabs (appearance only) + highlight one chart column
   ========================================================= */

(function () {
    'use strict';

    var period = document.querySelector('[data-profit-period]');
    if (!period) {
        return;
    }

    var buttons = period.querySelectorAll('button');

    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            buttons.forEach(function (other) {
                other.classList.toggle('is-active', other === button);
            });
        });
    });

    /* ---------------- Highlight the best month ---------------- */

    var best = document.querySelector('[data-chart-best]');
    if (best) {
        best.classList.add('is-highlight');
    }
})();
