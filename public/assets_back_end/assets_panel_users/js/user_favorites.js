/* =========================================================
   Users Panel - Favorites page script
   Remove favorite cards + toggle empty state
   ========================================================= */

(function () {
    'use strict';

    var grid = document.querySelector('[data-favorites-grid]');
    var empty = document.querySelector('[data-favorites-empty]');
    if (!grid) {
        return;
    }

    var removeButtons = grid.querySelectorAll('[data-favorite-remove]');

    removeButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            var card = button.closest('.favorite-card');
            if (!card) {
                return;
            }

            card.remove();

            if (empty && !grid.querySelector('.favorite-card')) {
                grid.hidden = true;
                empty.hidden = false;
            }
        });
    });
})();
