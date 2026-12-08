document.addEventListener('DOMContentLoaded', function () {
    var toggles = document.querySelectorAll('[data-password-toggle]');

    toggles.forEach(function (button) {
        button.addEventListener('click', function () {
            var inputId = button.getAttribute('data-password-toggle');
            var input = document.getElementById(inputId);

            if (!input) {
                return;
            }

            var showPassword = input.type === 'password';
            input.type = showPassword ? 'text' : 'password';
            button.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
            button.setAttribute(
                'aria-label',
                (showPassword ? 'Sembunyikan ' : 'Tampilkan ') +
                (inputId === 'current_password'
                    ? 'password saat ini'
                    : inputId === 'password'
                        ? 'password baru'
                        : 'konfirmasi password')
            );
        });
    });
});
