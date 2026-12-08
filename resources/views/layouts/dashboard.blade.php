<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1320">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Keuangan Keluarga">

    <title>@yield('title', 'Dashboard') - Keuangan Keluarga</title>

    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icons/favicon-32.png') }}">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('icons/favicon-48.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('icons/apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">

    {{-- Loader global (inline agar tidak tergantung cache file CSS/PWA) --}}
    <style>
        .app-loader{position:fixed;top:0;right:0;bottom:0;left:0;z-index:9998;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:14px;background:rgba(8,13,24,.62);-webkit-backdrop-filter:blur(3px);backdrop-filter:blur(3px);opacity:0;visibility:hidden;pointer-events:none;transition:opacity .18s ease,visibility 0s linear .18s}
        .app-loader.is-active{opacity:1;visibility:visible;pointer-events:auto;transition:opacity .18s ease}
        .app-loader-spinner{width:42px;height:42px;border:3px solid rgba(101,204,255,.18);border-top-color:#55c4ff;border-radius:50%;box-shadow:0 0 18px rgba(22,135,255,.18);animation:app-loader-spin .8s linear infinite}
        .app-loader-text{font-size:11px;letter-spacing:.3px;color:#9fb6cc}
        @keyframes app-loader-spin{to{transform:rotate(360deg)}}
        @media (prefers-reduced-motion:reduce){.app-loader-spinner{animation-duration:2.4s}}
    </style>

    @yield('styles')
</head>
<body class="app-body">
    <div class="app-loader" id="appLoader" role="status" aria-live="polite" aria-hidden="true">
        <div class="app-loader-spinner"></div>
        <span class="app-loader-text">Memuat…</span>
    </div>
    <script>
        /* Loader global otomatis:
           - pindah halaman (klik link internal, submit form, form.submit() dari SweetAlert)
           - request fetch / XMLHttpRequest (muncul bila > 250 ms, agar tidak berkedip)
           Pengecualian: beri atribut data-no-loader pada link/form (mis. unduhan file),
           atau header 'X-No-Loader' pada fetch/XHR.
           Manual (opsional): AppLoader.start() ... AppLoader.stop() */
        (function () {
            var loader = document.getElementById('appLoader');
            if (!loader) return;

            var pending = 0;
            var showTimer = null;
            var safetyTimer = null;

            function show() {
                clearTimeout(showTimer);
                showTimer = null;
                loader.classList.add('is-active');
                loader.setAttribute('aria-hidden', 'false');
                document.documentElement.setAttribute('aria-busy', 'true');
            }

            function hide() {
                clearTimeout(showTimer);
                showTimer = null;
                loader.classList.remove('is-active');
                loader.setAttribute('aria-hidden', 'true');
                document.documentElement.removeAttribute('aria-busy');
            }

            function begin(delay) {
                pending++;

                if (delay === 0) {
                    show();
                } else if (!showTimer && !loader.classList.contains('is-active')) {
                    showTimer = setTimeout(function () {
                        showTimer = null;
                        if (pending > 0) show();
                    }, delay);
                }
            }

            function end() {
                pending = Math.max(0, pending - 1);
                if (pending === 0) hide();
            }

            function beginNavigation() {
                begin(0);
                clearTimeout(safetyTimer);
                // Pengaman: jika halaman tidak benar-benar berpindah (mis. unduhan file), loader dilepas.
                safetyTimer = setTimeout(function () {
                    pending = 0;
                    hide();
                }, 30000);
            }

            // Kembali dari cache browser/PWA (tombol back) -> pastikan loader tidak tersangkut.
            window.addEventListener('pageshow', function () {
                clearTimeout(safetyTimer);
                pending = 0;
                hide();
            });

            // ----- Klik link internal -----
            document.addEventListener('click', function (event) {
                if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

                var anchor = event.target.closest ? event.target.closest('a[href]') : null;
                if (!anchor) return;

                setTimeout(function () {
                    if (event.defaultPrevented) return;
                    if (anchor.hasAttribute('download') || anchor.hasAttribute('data-no-loader')) return;

                    var target = anchor.getAttribute('target');
                    if (target && target !== '_self') return;

                    var href = anchor.getAttribute('href') || '';
                    if (!href || href.charAt(0) === '#' || /^(javascript|mailto|tel|sms|blob):/i.test(href)) return;

                    var url;
                    try { url = new URL(anchor.href, location.href); } catch (e) { return; }

                    if (url.origin !== location.origin) return;
                    if (url.pathname === location.pathname && url.search === location.search && url.hash) return;

                    beginNavigation();
                }, 0);
            }, false);

            // ----- Submit form biasa -----
            document.addEventListener('submit', function (event) {
                var form = event.target;
                if (!form || !form.getAttribute) return;

                setTimeout(function () {
                    if (event.defaultPrevented) return;
                    if (form.hasAttribute('data-no-loader')) return;

                    var target = form.getAttribute('target');
                    if (target && target !== '_self') return;

                    beginNavigation();
                }, 0);
            }, false);

            // ----- form.submit() lewat JavaScript (dipakai SweetAlert) tidak memicu event submit -----
            if (window.HTMLFormElement) {
                var nativeSubmit = HTMLFormElement.prototype.submit;

                HTMLFormElement.prototype.submit = function () {
                    var target = this.getAttribute && this.getAttribute('target');

                    if (!(this.hasAttribute && this.hasAttribute('data-no-loader')) && (!target || target === '_self')) {
                        beginNavigation();
                    }

                    return nativeSubmit.apply(this, arguments);
                };
            }

            // ----- fetch -----
            function hasNoLoaderHeader(headers) {
                if (!headers) return false;

                try {
                    if (typeof headers.has === 'function') return headers.has('X-No-Loader');

                    if (Array.isArray(headers)) {
                        return headers.some(function (pair) {
                            return String(pair[0]).toLowerCase() === 'x-no-loader';
                        });
                    }

                    return Object.keys(headers).some(function (key) {
                        return key.toLowerCase() === 'x-no-loader';
                    });
                } catch (e) {
                    return false;
                }
            }

            if (window.fetch) {
                var nativeFetch = window.fetch;

                window.fetch = function (input, init) {
                    var headers = (init && init.headers) || (input && input.headers);

                    if (hasNoLoaderHeader(headers)) {
                        return nativeFetch.apply(this, arguments);
                    }

                    begin(250);

                    return nativeFetch.apply(this, arguments).then(
                        function (response) { end(); return response; },
                        function (error) { end(); throw error; }
                    );
                };
            }

            // ----- XMLHttpRequest -----
            if (window.XMLHttpRequest) {
                var xhrSend = XMLHttpRequest.prototype.send;
                var xhrSetHeader = XMLHttpRequest.prototype.setRequestHeader;

                XMLHttpRequest.prototype.setRequestHeader = function (name) {
                    if (String(name).toLowerCase() === 'x-no-loader') this.__noLoader = true;
                    return xhrSetHeader.apply(this, arguments);
                };

                XMLHttpRequest.prototype.send = function () {
                    if (!this.__noLoader) {
                        var finished = false;

                        begin(250);

                        this.addEventListener('loadend', function () {
                            if (finished) return;
                            finished = true;
                            end();
                        });
                    }

                    return xhrSend.apply(this, arguments);
                };
            }

            window.AppLoader = {
                start: function () { begin(0); },
                stop: function () { end(); }
            };
        })();
    </script>

    <div class="app-shell">
        <main class="app-content">
            @yield('content')
        </main>
        <nav class="app-bottom-nav" aria-label="Navigasi utama">
            <a href="{{ route('dashboard') }}" class="app-bottom-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" {{ request()->routeIs('dashboard') ? 'aria-current=page' : '' }}>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="4" y="4" width="6" height="6" rx="1"></rect><rect x="14" y="4" width="6" height="6" rx="1"></rect><rect x="4" y="14" width="6" height="6" rx="1"></rect><rect x="14" y="14" width="6" height="6" rx="1"></rect></svg><span>Beranda</span>
            </a>
            <a href="{{ route('wallet.index') }}" class="app-bottom-nav-item {{ request()->routeIs('wallet.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="6" width="18" height="14" rx="2"></rect><path d="M7 6V4h10v2M3 11h18"></path><circle cx="16" cy="15" r="1"></circle></svg><span>Wallet</span>
            </a>
            <a href="{{ route('transaction.create') }}" class="app-bottom-nav-item add {{ request()->routeIs('transaction.create') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v8M8 12h8"></path></svg><span>Tambah</span>
            </a>
            <a href="{{ route('report.index') }}" class="app-bottom-nav-item {{ request()->routeIs('report.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 19V5M4 19h16M7 15l4-4 3 2 5-6"></path></svg><span>Laporan</span>
            </a>
            <a href="{{ route('other.index') }}" class="app-bottom-nav-item {{ request()->routeIs('other.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="3"></circle><path d="M5.5 20c.8-3.2 3-5 6.5-5s5.7 1.8 6.5 5"></path></svg><span>Lainnya</span>
            </a>
        </nav>
    </div>
    @yield('scripts')
    <script src="{{ asset('js/pwa-install.js') }}" defer></script>
    <script>
        document.addEventListener('focusin', function (event) {
            var element = event.target;
            if (element.matches('input[type="text"], input[type="number"], input[type="email"], input[type="search"], input[type="tel"], textarea')) {
                setTimeout(function () { element.select(); }, 0);
            }
        });
    </script>
</body>
</html>