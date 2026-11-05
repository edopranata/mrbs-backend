<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Identitas Aplikasi
    |--------------------------------------------------------------------------
    |
    | Semua nilai di file ini adalah DEFAULT. System Admin dapat menimpanya dari
    | menu Pengaturan (disimpan di tabel `settings`, lihat App\Services\AppSettings).
    |
    */

    'app_name' => env('MRBS_APP_NAME', 'MRBS'),

    'app_subtitle' => env('MRBS_APP_SUBTITLE', 'Booking Ruang Rapat'),

    // index.html frontend Vue hasil `npm run build:laravel`, disajikan untuk semua URL halaman.
    'spa_index' => public_path('app/index.html'),

    /*
    |--------------------------------------------------------------------------
    | Jam Operasional Ruang Rapat
    |--------------------------------------------------------------------------
    |
    | Booking hanya boleh dibuat di antara jam buka dan jam tutup (format H:i).
    |
    */

    'open_time' => env('MRBS_OPEN_TIME', '07:00'),

    'close_time' => env('MRBS_CLOSE_TIME', '20:00'),

    /*
    |--------------------------------------------------------------------------
    | Aturan Durasi & Pemesanan
    |--------------------------------------------------------------------------
    */

    // Interval jam booking (menit). Jam mulai & selesai harus kelipatan nilai ini,
    // misal 30 -> 09:00, 09:30, 10:00, dst.
    'slot_minutes' => (int) env('MRBS_SLOT_MINUTES', 30),

    // Durasi minimal satu booking (menit).
    'min_duration' => (int) env('MRBS_MIN_DURATION', 30),

    // Durasi maksimal satu booking (menit).
    'max_duration' => (int) env('MRBS_MAX_DURATION', 480),

    // Booking berulang: maksimal berapa minggu (termasuk minggu pertama).
    'max_repeat_weeks' => (int) env('MRBS_MAX_REPEAT_WEEKS', 8),

    // Seberapa jauh ke depan user biasa boleh memesan (hari). Admin tidak dibatasi.
    'max_advance_days' => (int) env('MRBS_MAX_ADVANCE_DAYS', 60),

    /*
    |--------------------------------------------------------------------------
    | Pemeliharaan Otomatis
    |--------------------------------------------------------------------------
    |
    | `php artisan mrbs:cleanup` dijalankan scheduler setiap hari pada `cleanup_time` (di VPS container
    | booking-scheduler, `schedule:work`; di shared hosting cron scripts/cron-schedule.sh). Tiga nilai pertama bisa diubah
    | System Admin dari menu Pengaturan. 0 = tidak dihapus / tidak dikosongkan otomatis.
    |
    */

    // Audit log lebih lama dari ini dihapus (hari).
    'audit_retention_days' => (int) env('MRBS_AUDIT_RETENTION_DAYS', 365),

    // Isi file log Laravel (storage/logs) lebih lama dari ini dihapus (hari).
    'log_retention_days' => (int) env('MRBS_LOG_RETENTION_DAYS', 14),

    // Seluruh cache aplikasi dikosongkan setiap N hari. Cache yang sudah kedaluwarsa dan sesi
    // lama selalu dibuang setiap kali pembersihan berjalan.
    'cache_clear_days' => (int) env('MRBS_CACHE_CLEAR_DAYS', 7),

    // Jam pembersihan harian (H:i, zona waktu aplikasi). 02:00 supaya tidak bersamaan dengan backup VPS pukul 01:00.
    'cleanup_time' => env('MRBS_CLEANUP_TIME', '02:00'),

    /*
    |--------------------------------------------------------------------------
    | Keamanan Login
    |--------------------------------------------------------------------------
    */

    'security' => [
        // Token login (web & Android) kedaluwarsa bila tidak dipakai selama N hari; pengguna yang
        // rutin memakai aplikasi tidak perlu login ulang. 0 = tidak pernah kedaluwarsa.
        'token_idle_days' => (int) env('MRBS_TOKEN_IDLE_DAYS', 30),

        // Setelah N kali password salah untuk satu username, username itu dikunci sementara
        // (berlaku dari IP mana pun). 0 = tanpa batas per username (batas per IP tetap berlaku).
        'login_max_attempts' => (int) env('MRBS_LOGIN_MAX_ATTEMPTS', 5),
        'login_lock_minutes' => max(1, (int) env('MRBS_LOGIN_LOCK_MINUTES', 15)),
    ],

];
