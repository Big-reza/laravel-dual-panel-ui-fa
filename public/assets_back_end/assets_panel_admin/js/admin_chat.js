// Chat page: insert the chosen emoji at the cursor position
(function () {
    'use strict';
    var input = document.querySelector('.chat-form textarea');
    var picker = document.querySelector('.emoji');
    if (!input || !picker) { return; }

    picker.querySelectorAll('[data-emoji]').forEach(function (button) {
        button.addEventListener('click', function () {
            input.setRangeText(button.textContent, input.selectionStart, input.selectionEnd, 'end');
            input.focus();
        });
    });
    // Close the picker when clicking elsewhere
    document.addEventListener('click', function (event) {
        if (!picker.contains(event.target)) { picker.open = false; }
    });
})();
