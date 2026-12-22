/* =========================================================
   Admin Panel - Contacts page script
   Copy contact values, inbox selection, chat render, reply toast
   ========================================================= */

(function () {
    'use strict';

    var toast = document.querySelector('.contact-toast');
    var toastTimer = null;

    function showToast(message) {
        if (!toast) {
            return;
        }
        toast.textContent = message;
        toast.classList.add('is-visible');
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(function () {
            toast.classList.remove('is-visible');
        }, 2000);
    }

    document.querySelectorAll('[data-copy]').forEach(function (button) {
        button.addEventListener('click', function () {
            var value = button.getAttribute('data-copy') || '';

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(value).then(function () {
                    showToast('مقدار کپی شد: ' + value);
                }).catch(function () {
                    showToast('کپی انجام نشد.');
                });
                return;
            }

            showToast('کپی در این مرورگر پشتیبانی نمی‌شود.');
        });
    });

    /* ---------------- Inbox + chat ---------------- */

    var conversations = [
        {
            name: 'سارا محمدی',
            messages: [
                { side: 'in', text: 'سلام، سفارش من دو روز پیش ثبت شده ولی هنوز ارسال نشده. لطفاً پیگیری کنید.', meta: 'سارا محمدی · ۲ ساعت پیش' },
                { side: 'out', text: 'سلام، سفارش شما امروز تحویل پست شد و کد رهگیری برایتان پیامک می‌شود.', meta: 'پشتیبانی · ۱ ساعت پیش' }
            ]
        },
        {
            name: 'علی رضایی',
            messages: [
                { side: 'in', text: 'سلام، هنگام پرداخت آنلاین صفحه خطا داد و مبلغ از حسابم کم شد.', meta: 'علی رضایی · دیروز' },
                { side: 'out', text: 'سلام، مبلغ تا ۷۲ ساعت آینده به حساب شما برمی‌گردد. لطفاً رسید را نگه دارید.', meta: 'پشتیبانی · دیروز' }
            ]
        },
        {
            name: 'مریم احمدی',
            messages: [
                { side: 'in', text: 'سلام، می‌خواهم کالای خریداری‌شده را مرجوع کنم. شرایط مرجوعی چیست؟', meta: 'مریم احمدی · ۲ روز پیش' },
                { side: 'out', text: 'سلام، تا ۷ روز پس از تحویل امکان مرجوعی وجود دارد. بسته‌بندی سالم باشد.', meta: 'پشتیبانی · ۲ روز پیش' }
            ]
        },
        {
            name: 'رضا کریمی',
            messages: [
                { side: 'in', text: 'سلام، سفارش من چه زمانی ارسال می‌شود؟', meta: 'رضا کریمی · ۳ روز پیش' },
                { side: 'out', text: 'سلام، سفارش شما تا پایان امروز ارسال می‌شود.', meta: 'پشتیبانی · ۳ روز پیش' }
            ]
        }
    ];

    var items = document.querySelectorAll('[data-contact]');
    var chatBody = document.querySelector('[data-chat-body]');
    var unreadBadge = document.querySelector('[data-contact-unread]');
    var countBadge = document.querySelector('[data-contact-count]');
    var search = document.querySelector('[data-contact-search]');
    var replyInput = document.querySelector('[data-reply-input]');
    var replyBtn = document.querySelector('[data-reply-send]');
    var activeIndex = 0;

    function toFa(value) {
        return String(value).replace(/\d/g, function (digit) {
            return '۰۱۲۳۴۵۶۷۸۹'[digit];
        });
    }

    function render(index) {
        var conversation = conversations[index];
        if (!conversation || !chatBody) {
            return;
        }
        chatBody.innerHTML = '';

        conversation.messages.forEach(function (message) {
            var bubble = document.createElement('div');
            bubble.className = 'chat-bubble ' + (message.side === 'out' ? 'is-out' : 'is-in');

            var text = document.createElement('p');
            text.textContent = message.text;

            var meta = document.createElement('small');
            meta.textContent = message.meta;

            bubble.appendChild(text);
            bubble.appendChild(meta);
            chatBody.appendChild(bubble);
        });

        chatBody.scrollTop = chatBody.scrollHeight;
    }

    function updateBadges() {
        var unread = 0;
        var visible = 0;

        items.forEach(function (item) {
            if (item.hidden) {
                return;
            }
            visible += 1;
            if (item.classList.contains('is-unread')) {
                unread += 1;
            }
        });

        if (unreadBadge) {
            unreadBadge.textContent = toFa(unread) + ' جدید';
        }
        if (countBadge) {
            countBadge.textContent = toFa(visible) + ' پیام';
        }
    }

    items.forEach(function (item) {
        item.addEventListener('click', function () {
            activeIndex = Number(item.getAttribute('data-contact')) || 0;
            item.classList.remove('is-unread');
            items.forEach(function (other) {
                other.classList.toggle('is-active', other === item);
            });
            render(activeIndex);
            updateBadges();
        });
    });

    function sendReply() {
        if (!replyInput) {
            return;
        }
        var text = replyInput.value.trim();
        if (!text) {
            showToast('متن پاسخ را بنویسید.');
            return;
        }

        var conversation = conversations[activeIndex];
        if (conversation) {
            conversation.messages.push({ side: 'out', text: text, meta: 'پشتیبانی · همین حالا' });
            render(activeIndex);
        }

        replyInput.value = '';
        showToast('پاسخ ارسال شد (فقط ظاهر)');
    }

    if (replyBtn) {
        replyBtn.addEventListener('click', sendReply);
    }

    if (replyInput) {
        replyInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                sendReply();
            }
        });
    }

    if (search) {
        search.addEventListener('input', function () {
            var query = search.value.trim().toLowerCase();
            items.forEach(function (item) {
                item.hidden = query.length > 0 && item.textContent.toLowerCase().indexOf(query) === -1;
            });
            updateBadges();
        });
    }

    render(activeIndex);
    updateBadges();
})();
