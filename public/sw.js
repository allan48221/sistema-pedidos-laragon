// Suba esse número toda vez que fizer uma mudança relevante no PWA
// (isso força os navegadores a descartarem o cache antigo)
const CACHE_VERSION = 'v1';
const CACHE_NAME = `sistema-pedidos-${CACHE_VERSION}`;

// Só o essencial pro "esqueleto" do app funcionar offline.
// NUNCA colocamos aqui páginas com dados (entregas, pedidos) — eles
// precisam vir sempre da rede pra não mostrar informação desatualizada.
const APP_SHELL = [
    '/manifest.json',
    '/offline.html',
    '/images/icons/icon-192.png',
    '/images/icons/icon-512.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(APP_SHELL))
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys
                    .filter((key) => key !== CACHE_NAME)
                    .map((key) => caches.delete(key))
            )
        )
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    const { request } = event;

    // Nunca intercepta métodos que alteram dados (POST, PATCH, DELETE...)
    // — iniciar entrega, mandar mensagem no chat, excluir, etc. têm que
    // sempre ir direto pro servidor.
    if (request.method !== 'GET') {
        return;
    }

    // Assets compilados pelo Vite (JS/CSS com hash no nome do arquivo)
    // podem ser cacheados de forma agressiva: cache primeiro, rede como fallback.
    if (request.url.includes('/build/')) {
        event.respondWith(
            caches.match(request).then((cached) => {
                if (cached) return cached;

                return fetch(request).then((response) => {
                    const clone = response.clone();
                    caches.open(CACHE_NAME).then((cache) => cache.put(request, clone));
                    return response;
                });
            })
        );
        return;
    }

    // Navegação entre telas (abrir uma página): tenta a rede primeiro,
    // pra garantir dados atualizados. Só cai pro offline.html se
    // estiver realmente sem internet.
    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request).catch(() =>
                caches.match(request).then((cached) => cached || caches.match('/offline.html'))
            )
        );
        return;
    }

    // Todo o resto (chamadas de API, imagens dinâmicas etc.) passa direto
    // pela rede, sem interferência do service worker.
});