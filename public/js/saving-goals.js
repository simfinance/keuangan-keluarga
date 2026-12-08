(function () {
    'use strict';

    document.addEventListener('submit', function (event) {
        var form = event.target.closest('form[data-confirm]');
        if (!form) return;

        var message = form.getAttribute('data-confirm') || 'Lanjutkan tindakan ini?';
        if (!window.confirm(message)) {
            event.preventDefault();
        }
    });
})();
