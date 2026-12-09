var staticCacheName = 'pwa-v' + new Date().getTime();
var filesToCache = [
  // '/offline',
  '/css/app.css',
  '/js/app.js',
  '/images/icons/icon-72x72.png',
  '/images/icons/icon-96x96.png',
  '/images/icons/icon-128x128.png',
  '/images/icons/icon-144x144.png',
  '/images/icons/icon-152x152.png',
  '/images/icons/icon-192x192.png',
  '/images/icons/icon-384x384.png',
  '/images/icons/icon-512x512.png',
];

// Cache on install
self.addEventListener('install', (event) => {
  this.skipWaiting();
  event.waitUntil(
    caches.open(staticCacheName).then((cache) => {
      return cache.addAll(filesToCache);
    }),
  );
});

// Clear cache on activate
self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames
          .filter((cacheName) => cacheName.startsWith('pwa-'))
          .filter((cacheName) => cacheName !== staticCacheName)
          .map((cacheName) => caches.delete(cacheName)),
      );
    }),
  );
});

// Serve from Cache
self.addEventListener('fetch', (event) => {
  // Skip caching for API requests
  if (event.request.url.includes('/api/')) {
    event.respondWith(fetch(event.request));
    return;
  }

  event.respondWith(
    caches
      .match(event.request)
      .then((response) => {
        return response || fetch(event.request);
      })
      .catch((error) => {
        console.log('Fetch failed; returning offline page instead.', error);
        // Return a proper Response object instead of undefined
        return new Response('Offline', {
          status: 503,
          statusText: 'Service Unavailable',
          headers: new Headers({
            'Content-Type': 'text/plain'
          })
        });
      }),
  );
});

self.addEventListener('push', function (e) {
	console.log('triggered push');
  if (!(self.Notification && self.Notification.permission === 'granted')) {
    //notifications aren't supported or permission not granted!
	console.log('issues');
    return;
  }

  if (e.data) {
	console.log('waiting for notification');
    let msg = e.data.json();
    e.waitUntil(
      self.registration.showNotification(msg.title, {
        body: msg.body,
        icon: msg.icon,
        actions: msg.actions,
        data: msg.data
      }),
    );
  }
});


self.addEventListener("notificationclick", function (event) {
  event.notification.close();

  var notificationData = event.notification.data;
  var rawUrl = notificationData && notificationData.url ? notificationData.url : self.location.origin;

  // Resolve target into an absolute URL and a path we can route to.
  var targetUrl;
  var targetPath;
  try {
    targetUrl = new URL(rawUrl, self.location.origin);
    targetPath = targetUrl.pathname + targetUrl.search + targetUrl.hash;
  } catch (e) {
    targetUrl = new URL(self.location.origin);
    targetPath = "/";
  }

  event.waitUntil(
    clients
      .matchAll({ type: "window", includeUncontrolled: true })
      .then(function (windowClients) {
        // Prefer reusing an already open app window: focus it and route it
        // to the target. This avoids a cold PWA start (the empty screen).
        for (var i = 0; i < windowClients.length; i++) {
          var client = windowClients[i];

          var sameOrigin = false;
          try {
            sameOrigin = new URL(client.url).origin === targetUrl.origin;
          } catch (e) {
            sameOrigin = false;
          }

          if (sameOrigin) {
            var focused = "focus" in client ? client.focus() : Promise.resolve(client);

            return Promise.resolve(focused).then(function (focusedClient) {
              var activeClient = focusedClient || client;
              if ("navigate" in activeClient) {
                return activeClient.navigate(targetPath).catch(function () {
                  return activeClient;
                });
              }
              return activeClient;
            });
          }
        }

        // No app window open yet: open a fresh one at the target.
        if (clients.openWindow) {
          return clients.openWindow(targetPath);
        }
      })
  );
});