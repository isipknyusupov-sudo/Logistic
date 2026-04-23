const CACHE_NAME = 'logistics-v1';
const urlsToCache = [
  '/',
  '/index.php',
  '/style.css',
  '/header.php',
  '/footer.php',
  '/orders.php',
  '/create_order.php',
  '/track.php',
  '/track_by_code.php',
  '/contact.php'
];

// Установка service worker
self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => cache.addAll(urlsToCache))
  );
});

// Перехват запросов
self.addEventListener('fetch', event => {
  event.respondWith(
    caches.match(event.request)
      .then(response => response || fetch(event.request))
  );
});

// Обновление кеша
self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(keys => {
      return Promise.all(
        keys.filter(key => key !== CACHE_NAME)
          .map(key => caches.delete(key))
      );
    })
  );
});