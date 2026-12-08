/* Service worker MRBS — dibuat otomatis saat build (lihat plugin `mrbsServiceWorker` di vite.config.js).
 *
 * - Tampilan aplikasi (index.html, JS, CSS, ikon) disimpan di perangkat agar aplikasi terbuka
 *   cepat dan tetap tampil saat koneksi buruk.
 * - Request /api TIDAK pernah di-cache: data jadwal & booking selalu dari server, sehingga
 *   ketersediaan ruangan tidak pernah usang.
 * - Versi baru menunggu sampai pengguna menekan "Muat ulang" (pesan SKIP_WAITING).
 */
const VERSION = 'e548b54354aa'
const CACHE = `mrbs-${VERSION}`
const PRECACHE = [
  "/app/assets/index-C707o5S9.js",
  "/app/assets/AuditLogView-BtyIiCl0.js",
  "/app/assets/BookingsView-oJPygh6b.js",
  "/app/assets/DashboardView-DnlcrMEv.js",
  "/app/assets/EmptyState-mBlz72Dd.js",
  "/app/assets/LoginView-BbOSU0oD.js",
  "/app/assets/MyBookingsView-D88ZlysZ.js",
  "/app/assets/PaginationBar-DW07MGJe.js",
  "/app/assets/ProfileView-Dm4krg2q.js",
  "/app/assets/RoomsView-BxORA2hB.js",
  "/app/assets/ScheduleView-Ca__AoHU.js",
  "/app/assets/SettingsView-BcOrSTRc.js",
  "/app/assets/UsersView-CGy2yR7t.js",
  "/app/assets/chevron-right-D6cgcjnU.js",
  "/app/assets/door-open-BeYdgeBQ.js",
  "/app/assets/info-CfQugVOx.js",
  "/app/assets/motion-CkivEe-k.js",
  "/app/assets/plus-e_6t1gVs.js",
  "/app/assets/search-BmQFwjJO.js",
  "/app/assets/index-Dg8_HAf9.css",
  "/app/index.html",
  "/app/favicon.svg",
  "/app/icons/apple-touch-icon.png",
  "/app/icons/icon-192.png",
  "/app/icons/icon-512.png",
  "/app/icons/maskable-512.png"
]
const INDEX = '/app/index.html'

self.addEventListener('install', (event) => {
  event.waitUntil(caches.open(CACHE).then((cache) => cache.addAll(PRECACHE)))
})

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches
      .keys()
      .then((keys) => Promise.all(keys.filter((k) => k.startsWith('mrbs-') && k !== CACHE).map((k) => caches.delete(k))))
      .then(() => self.clients.claim()),
  )
})

self.addEventListener('message', (event) => {
  if (event.data?.type === 'SKIP_WAITING') self.skipWaiting()
})

self.addEventListener('fetch', (event) => {
  const request = event.request
  if (request.method !== 'GET') return

  const url = new URL(request.url)
  if (url.origin !== self.location.origin) return

  // Data & endpoint server selalu langsung ke jaringan.
  if (url.pathname.startsWith('/api/') || ['/up', '/sw.js', '/manifest.webmanifest'].includes(url.pathname)) return

  // Halaman: utamakan jaringan (selalu versi terbaru); saat offline pakai tampilan tersimpan.
  if (request.mode === 'navigate') {
    event.respondWith(fetch(request).catch(() => caches.match(INDEX)))
    return
  }

  // Aset hasil build: dari cache (nama file ber-hash, aman disimpan lama).
  if (PRECACHE.includes(url.pathname)) {
    event.respondWith(caches.match(url.pathname).then((cached) => cached || fetch(request)))
  }
})
