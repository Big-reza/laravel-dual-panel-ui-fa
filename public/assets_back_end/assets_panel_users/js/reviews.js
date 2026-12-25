/* =========================================================
   Users Panel - Reviews page script
   Type filter tabs and remove review card
   ========================================================= */

(function () {
    'use strict';

    var list = document.querySelector('[data-reviews-list]');
    var empty = document.querySelector('[data-reviews-empty]');
    var tabs = document.querySelectorAll('[data-reviews-tabs] [data-filter]');
    var activeFilter = 'all';

    function apply() {
        if (!list) {
            return;
        }
        var cards = list.querySelectorAll('[data-review]');
        var visible = 0;

        cards.forEach(function (card) {
            var matches = activeFilter === 'all' || card.getAttribute('data-type') === activeFilter;
            card.hidden = !matches;
            if (matches) {
                visible += 1;
            }
        });

        list.hidden = visible === 0;
        if (empty) {
            empty.hidden = visible !== 0;
        }
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            activeFilter = tab.getAttribute('data-filter') || 'all';
            tabs.forEach(function (other) {
                other.classList.toggle('is-active', other === tab);
            });
            apply();
        });
    });

    if (list) {
        list.addEventListener('click', function (event) {
            var remove = event.target.closest('[data-review-remove]');
            if (!remove) {
                return;
            }
            var card = remove.closest('[data-review]');
            if (card) {
                card.remove();
                apply();
            }
        });
    }

    apply();
})();
