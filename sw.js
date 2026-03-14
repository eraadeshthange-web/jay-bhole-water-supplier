self.addEventListener("install", e => {
  e.waitUntil(
    caches.open("jaybhole-store").then(cache => {
      return cache.addAll(["index.html", "normal-jar.jpg", "chilled-jar.jpg", "owner.jpg", "event.jpg"]);
    })
  );
});

self.addEventListener("fetch", e => {
  e.respondWith(
    caches.match(e.request).then(response => {
      return response || fetch(e.request);
    })
  );
});