// StreakVibe Service Worker — PWA Offline Support
const CACHE_NAME = 'streakvibe-v1';
const STATIC_ASSETS = [
    '/',
    '/home',
    '/tasks',
    '/feed',
    '/profile',
    '/logwin',
    '/premium',
    '/css/streakVibe.css',
    '/js/streakVibe.js',
    '/manifest.json'
];

// Install — cache static assets
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(STATIC_ASSETS);
        })
    );
    self.skipWaiting();
});

// Activate — clean old caches
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key))
            );
        })
    );
    self.clients.claim();
});

// Fetch — network first, fall back to cache
self.addEventListener('fetch', (event) => {
    // Skip non-GET requests
    if (event.request.method !== 'GET') return;

    event.respondWith(
        fetch(event.request)
            .then((response) => {
                // Clone and cache the response
                const clone = response.clone();
                caches.open(CACHE_NAME).then((cache) => {
                    cache.put(event.request, clone);
                });
                return response;
            })
            .catch(() => {
                // Offline — serve from cache
                return caches.match(event.request).then((cached) => {
                    return cached || caches.match('/home');
                });
            })
    );
});
