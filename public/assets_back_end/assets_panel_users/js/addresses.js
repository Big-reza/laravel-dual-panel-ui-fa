/* =========================================================
   Users Panel - Addresses script
   Add, remove and choose the default address
   ========================================================= */

(function () {
    'use strict';

    var grid = document.querySelector('[data-address-grid]');
    if (!grid) {
        return;
    }

    var form = document.querySelector('[data-address-form]');
    var empty = document.querySelector('[data-address-empty]');
    var counter = document.querySelector('[data-address-count]');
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

    function cards() {
        return grid.querySelectorAll('[data-address-card]');
    }

    function refresh() {
        var list = cards();

        if (counter) {
            counter.textContent = list.length.toLocaleString('fa-IR');
        }
        if (empty) {
            empty.hidden = list.length !== 0;
        }
    }

    function bindCard(card) {
        var remove = card.querySelector('[data-address-remove]');
        var makeDefault = card.querySelector('[data-address-default]');

        if (remove) {
            remove.addEventListener('click', function () {
                card.remove();
                refresh();
                showToast('آدرس حذف شد');
            });
        }

        if (makeDefault) {
            makeDefault.addEventListener('click', function () {
                cards().forEach(function (item) {
                    var isTarget = item === card;
                    var badge = item.querySelector('[data-address-default-badge]');
                    var defaultButton = item.querySelector('[data-address-default]');

                    item.classList.toggle('is-default', isTarget);
                    if (badge) {
                        badge.hidden = !isTarget;
                    }
                    if (defaultButton) {
                        defaultButton.classList.toggle('is-hidden', isTarget);
                    }
                });
                showToast('آدرس پیش‌فرض تغییر کرد');
            });
        }
    }

    cards().forEach(bindCard);

    // ---------------- Add new address ----------------

    function field(name) {
        return form ? form.querySelector('[data-address-input="' + name + '"]') : null;
    }

    var saveButton = document.querySelector('[data-address-save]');
    if (saveButton && form) {
        saveButton.addEventListener('click', function () {
            var title = field('title') ? field('title').value.trim() : '';
            var receiver = field('receiver') ? field('receiver').value.trim() : '';
            var phone = field('phone') ? field('phone').value.trim() : '';
            var postal = field('postal') ? field('postal').value.trim() : '';
            var text = field('text') ? field('text').value.trim() : '';

            if (!title || !text) {
                showToast('عنوان و نشانی کامل را وارد کنید');
                return;
            }

            var card = document.createElement('article');
            card.className = 'card address-card';
            card.setAttribute('data-address-card', '');

            var head = document.createElement('div');
            head.className = 'address-head';
            var name = document.createElement('strong');
            name.textContent = title;
            var badge = document.createElement('span');
            badge.className = 'badge badge-users';
            badge.setAttribute('data-address-default-badge', '');
            badge.hidden = true;
            badge.textContent = 'پیش‌فرض';
            head.appendChild(name);
            head.appendChild(badge);
            card.appendChild(head);

            var meta = document.createElement('span');
            meta.className = 'address-meta';
            meta.textContent = receiver + (phone ? ' · ' + phone : '');
            card.appendChild(meta);

            var address = document.createElement('p');
            address.className = 'address-text';
            address.textContent = text;
            card.appendChild(address);

            if (postal) {
                var postalLine = document.createElement('span');
                postalLine.className = 'address-meta';
                postalLine.textContent = 'کد پستی: ' + postal;
                card.appendChild(postalLine);
            }

            var actions = document.createElement('div');
            actions.className = 'address-actions';

            var edit = document.createElement('button');
            edit.type = 'button';
            edit.className = 'btn btn-soft btn-sm';
            edit.setAttribute('data-toast', 'ویرایش آدرس (فقط ظاهر)');
            edit.textContent = 'ویرایش';

            var makeDefault = document.createElement('button');
            makeDefault.type = 'button';
            makeDefault.className = 'btn btn-outline btn-sm';
            makeDefault.setAttribute('data-address-default', '');
            makeDefault.textContent = 'انتخاب پیش‌فرض';

            var remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'btn btn-outline btn-sm danger';
            remove.setAttribute('data-address-remove', '');
            remove.textContent = 'حذف';

            actions.appendChild(edit);
            actions.appendChild(makeDefault);
            actions.appendChild(remove);
            card.appendChild(actions);

            grid.appendChild(card);
            bindCard(card);
            refresh();

            form.open = false;
            form.querySelectorAll('[data-address-input]').forEach(function (input) {
                if (input.getAttribute('data-address-input') !== 'receiver' && input.getAttribute('data-address-input') !== 'phone') {
                    input.value = '';
                }
            });
            showToast('آدرس جدید ذخیره شد (فقط ظاهر)');
        });
    }

    var cancel = document.querySelector('[data-address-cancel]');
    if (cancel && form) {
        cancel.addEventListener('click', function () {
            form.open = false;
        });
    }

    refresh();
})();
