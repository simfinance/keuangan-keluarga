
/* PWA Service Worker - Laravel 7 */

const CACHE_NAME = 'keuangan-keluarga-static-v3';

const APP_SHELL = [
    '/icons/icon-192.png',
    '/icons/icon-512.png',
    '/icons/apple-touch-icon.png'
];

const OFFLINE_URL = '/offline.html';

self.addEventListener('install', event =>
{
    event.waitUntil(
        (async () =>
        {
            const cache = await caches.open(CACHE_NAME);

            // Ambil offline.html versi terbaru dari hosting.
            const response = await fetch(OFFLINE_URL, {
                cache: 'reload'
            });

            if (!response.ok)
            {
                throw new Error('Gagal memuat offline.html');
            }

            await cache.put(OFFLINE_URL, response);

            // Simpan aset dasar PWA.
            await cache.addAll(APP_SHELL);

            // Aktifkan Service Worker baru.
            await self.skipWaiting();
        })()
    );
});

self.addEventListener('activate', event =>
{
    event.waitUntil(
        caches.keys()
            .then(keys =>
                Promise.all(
                    keys
                        .filter(key => key !== CACHE_NAME)
                        .map(key => caches.delete(key))
                )
            )
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', event =>
{
    const request = event.request;
    const url = new URL(request.url);

    // Hanya tangani GET dari domain aplikasi sendiri.
    if (
        request.method !== 'GET' ||
        url.origin !== self.location.origin
    )
    {
        return;
    }

    /*
     * Navigasi halaman:
     * Utamakan jaringan agar halaman dan data terbaru tetap digunakan.
     * Jika jaringan gagal, tampilkan halaman offline dari cache.
     */
    if (request.mode === 'navigate')
    {
        event.respondWith(
            fetch(request).catch(async () =>
            {
                const cache = await caches.open(CACHE_NAME);
                const offlinePage = await cache.match(OFFLINE_URL);

                if (offlinePage)
                {
                    return offlinePage;
                }

                return new Response(
                    'Anda sedang offline. Silakan periksa koneksi internet.',
                    {
                        status: 503,
                        headers: {
                            'Content-Type': 'text/plain; charset=UTF-8'
                        }
                    }
                );
            })
        );

        return;
    }

    // Jangan cache endpoint dan halaman sensitif sebagai aset.
    if (
        url.pathname.startsWith('/login') ||
        url.pathname.startsWith('/logout') ||
        url.pathname.startsWith('/transaction') ||
        url.pathname.startsWith('/wallet') ||
        url.pathname.startsWith('/debt') ||
        url.pathname.startsWith('/saving') ||
        url.pathname.startsWith('/report') ||
        url.pathname.startsWith('/api') ||
        url.pathname.includes('/password')
    )
    {
        return;
    }

    // Cache-first hanya untuk aset statis.
    if (/\.(?:css|js|png|jpg|jpeg|svg|webp|woff2?)$/i.test(url.pathname))
    {
        event.respondWith(
            caches.match(request).then(cached =>
            {
                if (cached)
                {
                    return cached;
                }

                return fetch(request).then(response =>
                {
                    if (response.ok)
                    {
                        const copy = response.clone();

                        caches.open(CACHE_NAME).then(cache =>
                        {
                            cache.put(request, copy);
                        });
                    }

                    return response;
                });
            })
        );
    }
});
