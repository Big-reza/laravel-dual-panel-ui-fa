/* =========================================================
   Users Panel - Cart page script
   Quantity stepper, remove item, totals and cart badges
   ========================================================= */

(function () {
    'use strict';

    var cart = document.querySelector('[data-cart]');
    if (!cart) {
        return;
    }

    var list = cart.querySelector('[data-cart-items]');
    var empty = cart.querySelector('[data-cart-empty]');
    var coupon = cart.querySelector('[data-cart-coupon]');
    var checkout = cart.querySelector('[data-checkout]');
    var subtotalEl = cart.querySelector('[data-cart-subtotal]');
    var discountEl = cart.querySelector('[data-cart-discount]');
    var totalEl = cart.querySelector('[data-cart-total]');
    var countEl = document.querySelector('[data-cart-count]');

    // Fixed sample discount
    var DISCOUNT = 150000;

    function toman(value) {
        return Math.max(0, value).toLocaleString('fa-IR') + ' تومان';
    }

    function update() {
        var items = list ? list.querySelectorAll('[data-cart-item]:not([hidden])') : [];
        var subtotal = 0;
        var count = 0;

        items.forEach(function (item) {
            var price = parseInt(item.getAttribute('data-price'), 10) || 0;
            var qty = parseInt(item.getAttribute('data-qty'), 10) || 1;
            var line = item.querySelector('[data-line-total]');
            var input = item.querySelector('.qty-box input');

            subtotal += price * qty;
            count += qty;

            if (line) {
                line.textContent = (price * qty).toLocaleString('fa-IR');
            }
            if (input) {
                input.value = qty.toLocaleString('fa-IR');
            }
        });

        var discount = items.length ? Math.min(DISCOUNT, subtotal) : 0;
        var hasItems = items.length > 0;

        if (subtotalEl) {
            subtotalEl.textContent = toman(subtotal);
        }
        if (discountEl) {
            discountEl.textContent = '−' + toman(discount);
        }
        if (totalEl) {
            totalEl.textContent = toman(subtotal - discount);
        }
        if (countEl) {
            countEl.textContent = count.toLocaleString('fa-IR') + ' قلم کالا';
        }

        // Keep the sidebar and topbar badges in sync
        document.querySelectorAll('.nav-badge, .icon-btn .icon-count').forEach(function (badge) {
            badge.textContent = count.toLocaleString('fa-IR');
        });

        if (list) {
            list.hidden = !hasItems;
        }
        if (coupon) {
            coupon.hidden = !hasItems;
        }
        if (checkout) {
            checkout.disabled = !hasItems;
        }
        if (empty) {
            empty.hidden = hasItems;
        }
    }

    if (list) {
        list.addEventListener('click', function (event) {
            var stepBtn = event.target.closest('[data-qty-step]');
            var removeBtn = event.target.closest('[data-cart-remove]');
            var item = event.target.closest('[data-cart-item]');

            if (!item) {
                return;
            }

            if (stepBtn) {
                var qty = parseInt(item.getAttribute('data-qty'), 10) || 1;
                var next = qty + parseInt(stepBtn.getAttribute('data-qty-step'), 10);
                item.setAttribute('data-qty', Math.max(1, next));
                update();
            }

            if (removeBtn) {
                item.remove();
                update();
            }
        });
    }

    update();
})();
