/* =========================================================
   Users Panel - Support tickets script
   List: search + status filter.
   Detail: reply, quote reply, emoji picker and attachment name.
   ========================================================= */

(function () {
    'use strict';

    /* ---------------- Ticket list: search + filter ---------------- */

    var list = document.querySelector('[data-tickets-list]');
    var search = document.querySelector('[data-tickets-search]');
    var tabs = document.querySelectorAll('[data-tickets-tabs] [data-filter]');
    var empty = document.querySelector('[data-tickets-empty]');
    var activeFilter = 'all';

    function apply() {
        if (!list) {
            return;
        }
        var query = search ? search.value.trim().toLowerCase() : '';
        var rows = list.querySelectorAll('.ticket-row');
        var visible = 0;

        rows.forEach(function (row) {
            var matchesQuery = !query || row.textContent.toLowerCase().indexOf(query) !== -1;
            var matchesFilter = activeFilter === 'all' || row.getAttribute('data-status') === activeFilter;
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

    /* ---------------- Ticket detail: reply ---------------- */

    var thread = document.querySelector('[data-thread]');
    var replyForm = document.querySelector('[data-reply-form]');

    if (!thread || !replyForm) {
        return;
    }

    var input = replyForm.querySelector('textarea');
    var replyBar = replyForm.querySelector('[data-reply-bar]');
    var replyQuote = replyForm.querySelector('[data-reply-quote]');
    var replyCancel = replyForm.querySelector('[data-reply-cancel]');
    var fileInput = replyForm.querySelector('[data-reply-file]');
    var fileName = replyForm.querySelector('[data-reply-filename]');
    var quoted = '';

    function setQuote(text) {
        quoted = text;
        if (replyBar && replyQuote) {
            replyQuote.textContent = text;
            replyBar.hidden = !text;
        }
    }

    // Reply button on every message fills the quote bar
    thread.addEventListener('click', function (event) {
        var button = event.target.closest('[data-reply-to]');
        if (!button) {
            return;
        }
        var bubble = button.closest('.thread-msg')
            ? button.closest('.thread-msg').querySelector('.msg-bubble')
            : null;
        var text = bubble ? bubble.textContent.trim() : '';

        setQuote(text.length > 90 ? text.slice(0, 90) + '…' : text);
        if (input) {
            input.focus();
        }
    });

    if (replyCancel) {
        replyCancel.addEventListener('click', function () {
            setQuote('');
        });
    }

    // Emoji picker appends the chosen emoji to the textarea
    replyForm.querySelectorAll('[data-emoji]').forEach(function (button) {
        button.addEventListener('click', function () {
            if (!input) {
                return;
            }
            input.value += button.getAttribute('data-emoji');
            input.focus();
            var picker = button.closest('details');
            if (picker) {
                picker.open = false;
            }
        });
    });

    // Show the chosen attachment name
    if (fileInput && fileName) {
        fileInput.addEventListener('change', function () {
            var file = fileInput.files && fileInput.files[0];
            fileName.textContent = file ? file.name : '';
            fileName.hidden = !file;
        });
    }

    replyForm.addEventListener('submit', function (event) {
        event.preventDefault();

        var text = input ? input.value.trim() : '';
        if (!text) {
            return;
        }

        // Build one message bubble from the reply text
        var item = document.createElement('div');
        item.className = 'thread-msg is-me';

        var bubble = document.createElement('div');
        bubble.className = 'msg-bubble';

        if (quoted) {
            var quote = document.createElement('span');
            quote.className = 'msg-quote';
            quote.textContent = quoted;
            bubble.appendChild(quote);
        }
        bubble.appendChild(document.createTextNode(text));

        var meta = document.createElement('div');
        meta.className = 'msg-meta';
        meta.innerHTML = '<span class="msg-author">شما</span><span>همین حالا</span>';
        var replyBtn = document.createElement('button');
        replyBtn.type = 'button';
        replyBtn.className = 'msg-reply';
        replyBtn.setAttribute('data-reply-to', '');
        replyBtn.textContent = 'پاسخ';
        meta.appendChild(replyBtn);

        item.appendChild(bubble);
        item.appendChild(meta);
        thread.appendChild(item);

        if (fileInput && fileName) {
            var file = fileInput.files && fileInput.files[0];
            if (file) {
                var attachment = document.createElement('span');
                attachment.className = 'thread-attachment';
                attachment.textContent = file.name;
                item.appendChild(attachment);
                fileInput.value = '';
                fileName.textContent = '';
                fileName.hidden = true;
            }
        }

        input.value = '';
        setQuote('');
        thread.scrollTop = thread.scrollHeight;
    });
})();
