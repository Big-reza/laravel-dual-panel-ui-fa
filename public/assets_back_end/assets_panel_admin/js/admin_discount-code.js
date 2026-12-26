// Fill the target input with a short random code (no look-alike characters)
document.querySelectorAll('[data-generate-code]').forEach(function (button) {
    button.addEventListener('click', function () {
        var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        var random = crypto.getRandomValues(new Uint8Array(6));
        var code = Array.from(random, function (n) { return chars[n % chars.length]; }).join('');
        document.getElementById(button.dataset.generateCode).value = 'AF-' + code;
    });
});
