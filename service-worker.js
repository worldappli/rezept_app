const CACHE_NAME = 'rezept-app-v2';
const OFFLINE_URL = '/rezept_app/offline.html';
const PRECACHE_URLS = [
  '/',
  '/rezept_app/index.php',
  '/rezept_app/manifest.json',
  '/rezept_app/assets/images/icon.png',
  '/rezept_app/global.css',
  '/rezept_app/header.php',
  OFFLINE_URL
];

// Mise en cache initiale
self.addEventListener('install', function(event) {
  event.waitUntil(
    caches.open(CACHE_NAME).then(function(cache) {
      return cache.addAll(PRECACHE_URLS);
    })
  );
  self.skipWaiting();
});

// Nettoyage des anciens caches
self.addEventListener('activate', function(event) {
  event.waitUntil(
    caches.keys().then(function(keys) {
      return Promise.all(
        keys.filter(function(key) {
          return key !== CACHE_NAME;
        }).map(function(key) {
          return caches.delete(key);
        })
      );
    })
  );
  self.clients.claim();
});

// Stratégie cache-first pour recettes et ingrédients, network-first pour le reste
self.addEventListener('fetch', function(event) {
  const url = event.request.url;
  if (url.includes('/rezept_app/recette') || url.includes('/rezept_app/service/zutat')) {
    // Recettes ou ingrédients : cache d'abord
    event.respondWith(
      caches.match(event.request).then(function(response) {
        return response || fetch(event.request).then(function(networkResponse) {
          return caches.open(CACHE_NAME).then(function(cache) {
            cache.put(event.request, networkResponse.clone());
            return networkResponse;
          });
        });
      }).catch(function() {
        return caches.match(OFFLINE_URL);
      })
    );
  } else {
    // Autres requêtes : réseau d'abord, puis cache
    event.respondWith(
      fetch(event.request).then(function(networkResponse) {
        return networkResponse;
      }).catch(function() {
        return caches.match(event.request).then(function(response) {
          return response || caches.match(OFFLINE_URL);
        });
      })
    );
  }
});
