(function () {
  'use strict';
  var deferredPrompt = null;
  var installBanner = null;
  var installButton = null;
  var dismissButton = null;
  var storageKey = 'kk-pwa-install-dismissed';

  function createInstallUi() {
    if (document.getElementById('pwa-install-banner')) return;
    var style = document.createElement('style');
    style.textContent = `
      #pwa-install-banner{position:fixed;z-index:1200;left:16px;right:16px;bottom:calc(88px + env(safe-area-inset-bottom));max-width:520px;margin:0 auto;padding:16px;background:#111f35;border:1px solid #263d5c;border-radius:18px;color:#f4f7fb;box-shadow:0 16px 48px rgba(0,0,0,.35);display:none;font:inherit}
      #pwa-install-banner .pwa-row{display:flex;align-items:center;gap:12px}
      #pwa-install-banner img{width:48px;height:48px;border-radius:12px;flex:0 0 auto}
      #pwa-install-banner .pwa-copy{flex:1;min-width:0}
      #pwa-install-banner strong{display:block;font-size:14px;margin-bottom:4px}
      #pwa-install-banner small{display:block;color:#a9b8ce;line-height:1.4;font-size:12px}
      #pwa-install-banner .pwa-actions{display:flex;gap:8px;margin-top:12px}
      #pwa-install-banner button{border:0;border-radius:10px;padding:10px 14px;font:600 13px inherit;cursor:pointer}
      #pwa-install-button{background:#3b82f6;color:white;flex:1}
      #pwa-install-dismiss{background:#22334c;color:#d9e3f1}
      #pwa-install-help{display:none;margin-top:10px;color:#c6d3e5;font-size:12px;line-height:1.5}
      @media(min-width:700px){#pwa-install-banner{bottom:24px;left:auto;right:24px;margin:0}}
    `;
    document.head.appendChild(style);
    installBanner = document.createElement('section');
    installBanner.id = 'pwa-install-banner';
    installBanner.setAttribute('role', 'region');
    installBanner.setAttribute('aria-label', 'Instal aplikasi');
    installBanner.innerHTML = '<div class="pwa-row"><img src="/icons/icon-192.png" alt=""><div class="pwa-copy"><strong>Pasang Keuangan Keluarga</strong><small>Akses lebih cepat langsung dari layar utama.</small></div></div><div class="pwa-actions"><button id="pwa-install-button" type="button">Install Aplikasi</button><button id="pwa-install-dismiss" type="button" aria-label="Tutup">Nanti</button></div><div id="pwa-install-help"></div>';
    document.body.appendChild(installBanner);
    installButton = document.getElementById('pwa-install-button');
    dismissButton = document.getElementById('pwa-install-dismiss');

    installButton.addEventListener('click', async function () {
      if (deferredPrompt) {
        deferredPrompt.prompt();
        var choice = await deferredPrompt.userChoice;
        deferredPrompt = null;
        if (choice && choice.outcome === 'accepted') hideBanner();
        else showManualHelp();
      } else {
        showManualHelp();
      }
    });
    dismissButton.addEventListener('click', function () {
      hideBanner();
      try { localStorage.setItem(storageKey, String(Date.now())); } catch (e) {}
    });
  }

  function showBanner() {
    if (window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone) return;
    try {
      var dismissedAt = Number(localStorage.getItem(storageKey) || 0);
      if (dismissedAt && Date.now() - dismissedAt < 7 * 24 * 60 * 60 * 1000) return;
    } catch (e) {}
    createInstallUi();
    installBanner.style.display = 'block';
  }
  function hideBanner() {
    if (installBanner) installBanner.style.display = 'none';
  }
  function showManualHelp() {
    createInstallUi();
    var help = document.getElementById('pwa-install-help');
    var isIOS = /iphone|ipad|ipod/i.test(navigator.userAgent);
    help.textContent = isIOS
      ? 'Di Safari: tekan tombol Bagikan, lalu pilih Tambahkan ke Layar Utama.'
      : 'Di Chrome: buka menu ⋮ lalu pilih Install aplikasi atau Tambahkan ke layar utama. Jika pilihan belum tersedia, periksa kelayakan PWA dan muat ulang halaman.';
    help.style.display = 'block';
    installButton.textContent = 'Petunjuk instalasi';
  }

  window.addEventListener('beforeinstallprompt', function (event) {
    event.preventDefault();
    deferredPrompt = event;
    showBanner();
  });
  window.addEventListener('appinstalled', function () {
    hideBanner();
    deferredPrompt = null;
    try { localStorage.removeItem(storageKey); } catch (e) {}
  });

  if ('serviceWorker' in navigator && /^https?:$/.test(location.protocol)) {
    window.addEventListener('load', function () {
      navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(function (error) {
        console.error('Service worker gagal didaftarkan:', error);
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    createInstallUi();
    // Manual fallback is shown only after a short delay when install prompt event is unavailable.
    window.setTimeout(function () {
      if (!deferredPrompt && !window.matchMedia('(display-mode: standalone)').matches && !window.navigator.standalone) {
        showBanner();
      }
    }, 1800);
  });
})();