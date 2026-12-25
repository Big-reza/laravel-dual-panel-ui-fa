/* =========================================================
   Users Panel - Wallet script
   Charge presets, balance update, transaction filter + search
   ========================================================= */

(function () {
    'use strict';

    var amountInput = document.querySelector('[data-wallet-amount]');
    var chips = document.querySelectorAll('[data-amount-chips] [data-amount]');
    var payButton = document.querySelector('[data-wallet-pay]');
    var balance = document.querySelector('[data-wallet-balance]');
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

    function money(value) {
        return Math.round(value).toLocaleString('fa-IR') + ' تومان';
    }

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            chips.forEach(function (other) {
                other.classList.toggle('is-active', other === chip);
            });
            if (amountInput) {
                amountInput.value = chip.getAttribute('data-amount') || '';
            }
        });
    });

    if (amountInput) {
        amountInput.addEventListener('input', function () {
            var value = amountInput.value;
            chips.forEach(function (chip) {
                chip.classList.toggle('is-active', chip.getAttribute('data-amount') === value);
            });
        });
    }

    if (payButton && amountInput) {
        payButton.addEventListener('click', function () {
            var amount = parseFloat(amountInput.value);

            if (isNaN(amount) || amount < 10000) {
                showToast('حداقل مبلغ شارژ ۱۰٬۰۰۰ تومان است');
                return;
            }

            if (balance) {
                // Demo only: add the amount to the shown balance
                var current = parseInt(balance.getAttribute('data-value') || '450000', 10);
                var next = current + amount;
                balance.setAttribute('data-value', String(next));
                balance.textContent = money(next);
            }

            showToast('کیف پول به مبلغ ' + money(amount) + ' شارژ شد (فقط ظاهر)');
        });
    }

    // ---------------- Transactions filter + search ----------------

    var table = document.getElementById('wallet-table');
    if (!table) {
        return;
    }

    var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr[data-wallet-row]'));
    var search = document.querySelector('[data-wallet-search]');
    var tabs = document.querySelectorAll('[data-wallet-tabs] [data-filter]');
    var empty = document.querySelector('[data-wallet-empty]');
    var activeFilter = 'all';

    function apply() {
        var query = search ? search.value.trim().toLowerCase() : '';
        var visible = 0;

        rows.forEach(function (row) {
            var matchesQuery = !query || row.textContent.toLowerCase().indexOf(query) !== -1;
            var matchesFilter = activeFilter === 'all' || row.getAttribute('data-type') === activeFilter;
            var show = matchesQuery && matchesFilter;
            row.hidden = !show;
            if (show) {
                visible += 1;
            }
        });

        if (empty) {
            empty.hidden = visible !== 0;
        }
    }

    if (search) {
        search.addEventListener('input', apply);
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
})();
