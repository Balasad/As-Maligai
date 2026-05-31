const CACHE_NAME    = 'as-maligai-v1';
const OFFLINE_URL   = '/offline';

// Assets to pre-cache on install
const PRECACHE = [
    '/',
    '/products',
    '/offers',
    '/contact',
    '/offline',
    '/manifest.json',
];

// ── Install: pre-cache shell pages ─────────────────────────
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME).then(cache => cache.addAll(PRECACHE))
    );
    self.skipWaiting();
});

// ── Activate: delete old caches ────────────────────────────
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(keys =>
            Promise.all(keys.filter(k => k !== CACHE_NAME).map(k => caches.delete(k)))
        )
    );
    self.clients.claim();
});

// ── Fetch: network-first for pages, cache-first for assets ─
self.addEventListener('fetch', event => {
    const { request } = event;
    const url = new URL(request.url);

    // Skip non-GET and cross-origin (e.g. Unsplash images, Google Fonts)
    if (request.method !== 'GET') return;
    if (url.origin !== self.location.origin) return;

    // HTML pages → network first, fallback to cache, then offline page
    if (request.headers.get('accept')?.includes('text/html')) {
        event.respondWith(
            fetch(request)
                .then(res => {
                    const clone = res.clone();
                    caches.open(CACHE_NAME).then(c => c.put(request, clone));
                    return res;
                })
                .catch(() =>
                    caches.match(request).then(cached => cached || caches.match(OFFLINE_URL))
                )
        );
        return;
    }

    // CSS / JS / fonts → cache first, fallback network
    if (url.pathname.match(/\.(css|js|woff2?|ttf)$/)) {
        event.respondWith(
            caches.match(request).then(cached => cached || fetch(request).then(res => {
                caches.open(CACHE_NAME).then(c => c.put(request, res.clone()));
                return res;
            }))
        );
        return;
    }
});
