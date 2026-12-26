/* =========================================================
   Users Panel - Dashboard page script
   Staggered dashboard card reveal
   ========================================================= */

(function () {
    'use strict';

    var revealItems = document.querySelectorAll('.reveal');

    revealItems.forEach(function (item, index) {
        window.setTimeout(function () {
            item.classList.add('is-visible');
        }, 80 * index);
    });
})();
