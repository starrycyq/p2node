// P2Node Service Worker
// 策略:静态资源 cache-first(壳子离线可开),HTML network-first(内容永远是活的)。
// 节点站点可随时关机——SW 只缓存自己的静态资源,不缓存任何节点内容。

const CACHE = 'p2node-shell-v1';
const SHELL = [
    '/',
    '/static/tailwind.min.js',
    '/static/alpine.min.js',
    '/static/aos.js',
    '/static/aos.css',
    '/static/fonts/fonts.css',
    '/themes/default/assets/compat.css',
    '/modules/_core/realtime/static/signal.js',
    '/static/icons/p2node-192.png',
    '/static/icons/p2node-512.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE).then((cache) => cache.addAll(SHELL)).then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k)))
        ).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return;

    const url = new URL(req.url);
    // 只处理同源请求
    if (url.origin !== self.location.origin) return;

    // HTML:network-first,失败回退缓存壳子
    if (req.mode === 'navigate' || (req.headers.get('accept') || '').includes('text/html')) {
        event.respondWith(
            fetch(req).catch(() => caches.match('/').then((r) => r || Response.error()))
        );
        return;
    }

    // 静态资源:cache-first
    event.respondWith(
        caches.match(req).then((cached) =>
            cached || fetch(req).then((res) => {
                // 只缓存成功的基础类型响应
                if (res.ok && (res.type === 'basic' || res.type === 'default')) {
                    const copy = res.clone();
                    caches.open(CACHE).then((cache) => cache.put(req, copy));
                }
                return res;
            })
        )
    );
});
