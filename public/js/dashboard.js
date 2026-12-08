document.addEventListener('DOMContentLoaded', function () {
    var button = document.querySelector('.dashboard-balance-toggle');
    var refresh = document.querySelector('.dashboard-balance-refresh');
    var updated = document.getElementById('balanceUpdated');
    var items = document.querySelectorAll('[data-sensitive]');

    if (!button || !items.length) return;

    var MASK = '••••••';
    var icon = button.querySelector('svg');
    var visibleMarkup = '<path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"></path><circle cx="12" cy="12" r="2.5"></circle>';
    var hiddenMarkup = '<path d="M3 3l18 18"></path><path d="M10.6 5.1A9.8 9.8 0 0 1 12 5c6 0 9.5 7 9.5 7a16.5 16.5 0 0 1-3.1 3.8"></path><path d="M6.1 6.1C3.8 7.8 2.5 12 2.5 12s3.5 6 9.5 6a9.8 9.8 0 0 0 2.2-.3"></path>';

    // Default: disensor setiap halaman dibuka.
    var hidden = true;

    function find(key) {
        return document.querySelector('[data-sensitive="' + key + '"]');
    }

    function apply() {
        items.forEach(function (el) {
            if (hidden) {
                el.classList.add('is-hidden');
                el.textContent = MASK;
            } else {
                el.classList.remove('is-hidden');
                el.textContent = el.getAttribute('data-balance');
            }
        });

        button.setAttribute('aria-pressed', hidden ? 'true' : 'false');
        button.setAttribute('aria-label', hidden ? 'Tampilkan saldo' : 'Sembunyikan saldo');
        button.setAttribute('title', hidden ? 'Tampilkan saldo' : 'Sembunyikan saldo');
        if (icon) icon.innerHTML = hidden ? hiddenMarkup : visibleMarkup;
    }

    apply();

    button.addEventListener('click', function () {
        hidden = !hidden;
        apply();
    });

    if (refresh) {
        refresh.addEventListener('click', function () {
            if (refresh.disabled) return;

            refresh.disabled = true;
            refresh.classList.add('is-loading');

            var url = refresh.getAttribute('data-refresh-url') + '?_=' + Date.now();

            fetch(url, {
                credentials: 'same-origin',
                cache: 'no-store',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-No-Loader': '1' // spinner ada di tombol, bukan loader global
                }
            })
                .then(function (response) {
                    if (!response.ok) throw new Error('HTTP ' + response.status);
                    return response.json();
                })
                .then(function (data) {
                    var total = find('total');
                    if (total) total.setAttribute('data-balance', data.formatted);

                    if (Array.isArray(data.members)) {
                        data.members.forEach(function (member) {
                            var el = find('member-' + member.id);
                            if (el) el.setAttribute('data-balance', member.formatted);
                        });
                    }

                    // Jika sedang disensor, tetap disensor.
                    apply();

                    if (updated) updated.textContent = ' · diperbarui ' + data.updated_at;
                })
                .catch(function () {
                    if (updated) updated.textContent = ' · gagal memperbarui';
                })
                .then(function () {
                    refresh.disabled = false;
                    refresh.classList.remove('is-loading');
                });
        });
    }
});