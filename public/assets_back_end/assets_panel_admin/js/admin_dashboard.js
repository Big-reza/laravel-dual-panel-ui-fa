/* =========================================================
   Admin Panel - Dashboard page script
   Staggered card reveal + status bar fill
   ========================================================= */

(function () {
    'use strict';

    var revealItems = document.querySelectorAll('.reveal');

    revealItems.forEach(function (item, index) {
        window.setTimeout(function () {
            item.classList.add('is-visible');
        }, 80 * index);
    });

    var progressBars = document.querySelectorAll('.progress-bar[data-value]');

    progressBars.forEach(function (bar) {
        var value = Number(bar.getAttribute('data-value'));
        if (!value || value < 0 || value > 100) {
            value = 0;
        }
        window.setTimeout(function () {
            bar.style.width = value + '%';
        }, 250);
    });
})();
