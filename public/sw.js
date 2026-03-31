const CACHE_NAME = 'orgamawa-v1';
const STATIC_ASSETS = [
    '/manifest.json',
    '/images/icons/icon-192x192.png',
    '/images/icons/icon-512x512.png'
];

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME).then(cache => {
            return cache.addAll(STATIC_ASSETS);
        })
    );
});

self.addEventListener('fetch', event => {
    // Only handle GET requests
    if (event.request.method !== 'GET') return;

    // Static Asset Strategy: Stale-While-Revalidate
    if (event.request.url.match(/\.(css|js|png|jpg|jpeg|gif|svg|woff2?|ttf|eot|webp)$/i)) {
        event.respondWith(
            caches.match(event.request).then(cachedResponse => {
                const fetchPromise = fetch(event.request).then(networkResponse => {
                    caches.open(CACHE_NAME).then(cache => {
                        cache.put(event.request, networkResponse.clone());
                    });
                    return networkResponse;
                }).catch(() => {
                    return cachedResponse;
                });
                
                return cachedResponse || fetchPromise;
            })
        );
        return;
    }

    // Network First Strategy for HTML / API navigation
    if (event.request.mode === 'navigate' || event.request.headers.get('accept').includes('text/html')) {
        event.respondWith(
            fetch(event.request).catch(error => {
                // Return generic offline page or cached index if available, since it's a dynamic app
                return caches.match('/');
            })
        );
    }
});
