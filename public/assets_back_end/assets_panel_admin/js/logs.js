/* =========================================================
   Admin Panel - System logs script
   Tab switching + log level filter
   ========================================================= */

(function () {
    'use strict';

    var tabs = document.querySelectorAll('[data-logs-tabs] [data-log-tab]');
    var panels = document.querySelectorAll('[data-log-panel]');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            var target = tab.getAttribute('data-log-tab');

            tabs.forEach(function (other) {
                other.classList.toggle('is-active', other === tab);
            });
            panels.forEach(function (panel) {
                panel.hidden = panel.getAttribute('data-log-panel') !== target;
            });
        });
    });

    var level = document.querySelector('[data-log-level]');
    if (!level) {
        return;
    }

    level.addEventListener('change', function () {
        var value = level.value;
        document.querySelectorAll('.log-line[data-level]').forEach(function (line) {
            line.hidden = value !== 'all' && line.getAttribute('data-level') !== value;
        });
    });
})();
