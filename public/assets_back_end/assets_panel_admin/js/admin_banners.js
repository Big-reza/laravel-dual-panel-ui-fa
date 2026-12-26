// Banners page: preview the chosen image before saving
(function () {
    'use strict';
    var input = document.querySelector('[data-banner-file]');
    var preview = document.querySelector('[data-banner-preview]');
    if (!input || !preview) { return; }
    input.addEventListener('change', function () {
        var file = input.files[0];
        preview.hidden = !file;
        if (file) { preview.src = URL.createObjectURL(file); }
    });
})();
