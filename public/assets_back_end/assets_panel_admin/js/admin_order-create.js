/* =========================================================
   Admin Panel - Create order / invoice script
   Item rows, live row totals and order totals
   ========================================================= */

(function () {
    'use strict';

    var wrap = document.querySelector('[data-order-items]');
    var addButton = document.querySelector('[data-add-item]');
    var template = document.getElementById('order-item-template');
    var shippingInput = document.querySelector('[data-shipping]');
    var discountInput = document.querySelector('[data-discount]');
    var sumItems = document.querySelector('[data-sum-items]');
    var sumShipping = document.querySelector('[data-sum-shipping]');
    var sumDiscount = document.querySelector('[data-sum-discount]');
    var sumTotal = document.querySelector('[data-sum-total]');
    if (!wrap) {
        return;
    }

    function money(value) {
        return Math.round(value).toLocaleString('fa-IR') + ' تومان';
    }

    function number(input) {
        var value = parseFloat(input && input.value);
        return isNaN(value) || value < 0 ? 0 : value;
    }

    function recalc() {
        var itemsTotal = 0;

        wrap.querySelectorAll('.order-item-row').forEach(function (row) {
            var qty = number(row.querySelector('[data-qty]'));
            var price = number(row.querySelector('[data-price]'));
            var total = qty * price;
            var cell = row.querySelector('[data-row-total]');
            if (cell) {
                cell.textContent = money(total);
            }
            itemsTotal += total;
        });

        var shipping = number(shippingInput);
        var discount = number(discountInput);
        var total = Math.max(itemsTotal + shipping - discount, 0);

        if (sumItems) { sumItems.textContent = money(itemsTotal); }
        if (sumShipping) { sumShipping.textContent = money(shipping); }
        if (sumDiscount) { sumDiscount.textContent = money(discount); }
        if (sumTotal) { sumTotal.textContent = money(total); }
    }

    function bindRow(row) {
        row.querySelectorAll('[data-qty], [data-price]').forEach(function (input) {
            input.addEventListener('input', recalc);
        });

        var remove = row.querySelector('[data-remove-row]');
        if (remove) {
            remove.addEventListener('click', function () {
                if (wrap.querySelectorAll('.order-item-row').length > 1) {
                    row.remove();
                    recalc();
                }
            });
        }
    }

    wrap.querySelectorAll('.order-item-row').forEach(bindRow);

    if (addButton && template) {
        addButton.addEventListener('click', function () {
            var fragment = template.content.cloneNode(true);
            var row = fragment.querySelector('.order-item-row');
            wrap.appendChild(fragment);
            if (row) {
                bindRow(row);
            }
            recalc();
        });
    }

    if (shippingInput) { shippingInput.addEventListener('input', recalc); }
    if (discountInput) { discountInput.addEventListener('input', recalc); }

    recalc();
})();
