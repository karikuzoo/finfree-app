<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    |
    | This value is the name of your application, which will be used when the
    | framework needs to place the application's name in a notification or
    | other UI elements where an application name needs to be displayed.
    |
    */

    'name' => env('APP_NAME', 'Arus'),

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    |
    | This value determines the "environment" your application is currently
    | running in. This may determine how you prefer to configure various
    | services the application utilizes. Set this in your ".env" file.
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode
    |--------------------------------------------------------------------------
    |
    | When your application is in debug mode, detailed error messages with
    | stack traces will be shown on every error that occurs within your
    | application. If disabled, a simple generic error page is shown.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    |
    | This URL is used by the console to properly generate URLs when using
    | the Artisan command line tool. You should set this to the root of
    | the application so that it's available within Artisan commands.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    |
    | Zona waktu aplikasi. Arus melayani pengguna Indonesia, dan seluruh
    | tanggalnya bermakna waktu setempat — bukan waktu server.
    |
    | Bawaan Laravel adalah UTC, dan itu keliru di sini: UTC tertinggal 7 jam
    | dari WIB, sehingga setiap hari antara pukul 00.00 dan 07.00 WIB aplikasi
    | masih menganggap "hari ini" adalah kemarin. Akibatnya lingkaran hari ini
    | di kalender meleset, hitungan hari beruntun bisa putus padahal pengguna
    | menyetor, tanggal bawaan form setoran salah, dan pengingat pukul 20.00
    | terbaca "belum lewat" padahal di jam dinding sudah lewat.
    |
    | Nilainya ditaruh sebagai DEFAULT di berkas ini, bukan hanya di `.env`.
    | Alasannya: `.env` tidak ikut `git pull`, jadi menaruhnya di sana saja
    | membuat anggota tim lain diam-diam tetap berjalan di UTC. Tetap bisa
    | ditimpa lewat env bila suatu saat dibutuhkan.
    |
    */

    'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta'),

    /*
    | Proxy yang dipercaya untuk header X-Forwarded-* (alamat asli pengunjung,
    | HTTPS). KOSONG secara bawaan: tanpa proxy, mempercayai header itu
    | membuat siapa pun bisa memalsukan IP-nya dan lolos dari batas laju
    | login. Isi '*' hanya bila Arus memang di belakang proxy/tunnel
    | (Cloudflare Tunnel saat dipamerkan dari laptop) — lihat
    | AppServiceProvider::trustProxiesFromConfig().
    */
    'trusted_proxies' => env('TRUSTED_PROXIES'),

    /*
    |--------------------------------------------------------------------------
    | Application Locale Configuration
    |--------------------------------------------------------------------------
    |
    | The application locale determines the default locale that will be used
    | by Laravel's translation / localization methods. This option can be
    | set to any locale for which you plan to have translation strings.
    |
    */

    'locale' => env('APP_LOCALE', 'en'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    /*
    |--------------------------------------------------------------------------
    | Encryption Key
    |--------------------------------------------------------------------------
    |
    | This key is utilized by Laravel's encryption services and should be set
    | to a random, 32 character string to ensure that all encrypted values
    | are secure. You should do this prior to deploying the application.
    |
    */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Maintenance Mode Driver
    |--------------------------------------------------------------------------
    |
    | These configuration options determine the driver used to determine and
    | manage Laravel's "maintenance mode" status. The "cache" driver will
    | allow maintenance mode to be controlled across multiple machines.
    |
    | Supported drivers: "file", "cache"
    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];
