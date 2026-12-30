// HRIS Asia Raya — one PWA shell for every application route.
var CACHE = 'asiaraya-hris-v5';
var CACHE_PREFIX = 'asiaraya-hris-';
var ASSETS = [
  './assets/css/app.css?v=pwa-shell-v4',
  './assets/js/app.js?v=pwa-shell-v5',
  './offline.html'
];

function cacheSuccessfulResponse(request, response) {
  if (!response || !response.ok) return Promise.resolve(response);
  var copy = response.clone();
  return caches.open(CACHE)
    .then(function (cache) { return cache.put(request, copy); })
    .catch(function () { /* The live response still works if storage is unavailable. */ })
    .then(function () { return response; });
}

self.addEventListener('install', function (event) {
  event.waitUntil(
    caches.open(CACHE)
      .then(function (cache) { return cache.addAll(ASSETS); })
      .then(function () { return self.skipWaiting(); })
  );
});

self.addEventListener('activate', function (event) {
  event.waitUntil(caches.keys().then(function (keys) {
    return Promise.all(keys.filter(function (key) {
      return key.indexOf(CACHE_PREFIX) === 0 && key !== CACHE;
    }).map(function (key) {
      return caches.delete(key);
    }));
  }).then(function () { return self.clients.claim(); }));
});

self.addEventListener('fetch', function (event) {
  var request = event.request;
  if (request.method !== 'GET') return;

  var url = new URL(request.url);
  if (url.origin !== self.location.origin) return;

  // Never cache server-rendered HR pages, API responses, documents or uploads.
  // Each app route keeps its regular sidebar when online; offline navigation
  // falls back to a non-personalized page instead of exposing stale HR data.
  if (request.mode === 'navigate') {
    var offlineUrl = new URL('./offline.html', self.registration.scope).toString();
    event.respondWith(fetch(request).catch(function () {
      return caches.match(offlineUrl).then(function (response) {
        return response || new Response('Anda sedang offline.', {
          status: 503,
          headers: { 'Content-Type': 'text/plain; charset=utf-8' }
        });
      });
    }));
    return;
  }

  // Versioned company-logo URLs are safe to retain for offline chrome and
  // network-first so a Company Settings change becomes visible immediately.
  if (url.pathname.indexOf('/company/logo') !== -1) {
    event.respondWith(fetch(request)
      .then(function (response) { return cacheSuccessfulResponse(request, response); })
      .catch(function () { return caches.match(request); }));
    return;
  }

  // Keep the latest public, dynamic manifest for offline launch metadata.
  if (url.pathname.endsWith('/manifest.webmanifest')) {
    event.respondWith(fetch(request)
      .then(function (response) { return cacheSuccessfulResponse(request, response); })
      .catch(function () { return caches.match(request); }));
    return;
  }

  // Static application assets use cache-first; HTML and private data never do.
  if (url.pathname.indexOf('/assets/') !== -1) {
    event.respondWith(caches.match(request).then(function (cached) {
      if (cached) return cached;
      return fetch(request).then(function (response) {
        return cacheSuccessfulResponse(request, response);
      });
    }));
  }
});
