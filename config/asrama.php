<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Geofence Asrama
    |--------------------------------------------------------------------------
    |
    | Titik koordinat pusat asrama dan radius toleransi (meter) yang
    | digunakan untuk memvalidasi laporan kepulangan mahasiswa.
    |
    */

    'geofence' => [
        'latitude' => (float) env('ASRAMA_LATITUDE', -8.0967762),
        'longitude' => (float) env('ASRAMA_LONGITUDE', 112.1791154),
        'radius_meters' => (int) env('ASRAMA_RADIUS_METERS', 200),
    ],

    /*
    |--------------------------------------------------------------------------
    | Batas Waktu Izin
    |--------------------------------------------------------------------------
    |
    | Jam maksimal kepulangan untuk masing-masing jenis izin. Nilai ini
    | dipakai baik oleh controller maupun tampilan (Blade/JS).
    |
    */

    'pesiar' => [
        'max_return_time' => env('PESIAR_MAX_RETURN_TIME', '22:00'),
    ],

    'bermalam' => [
        'return_time' => env('BERMALAM_RETURN_TIME', '06:30'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Bukti Foto Kepulangan
    |--------------------------------------------------------------------------
    |
    | Foto disimpan pada disk privat (bukan public) dan hanya dapat diakses
    | oleh pengelola melalui route terautentikasi.
    |
    */

    'return_photo' => [
        'disk' => env('RETURN_PHOTO_DISK', 'local'),
        'max_base64_length' => (int) env('RETURN_PHOTO_MAX_BASE64_LENGTH', 7000000),
        'max_bytes' => (int) env('RETURN_PHOTO_MAX_BYTES', 5 * 1024 * 1024),
    ],

    /*
    |--------------------------------------------------------------------------
    | Web Push (VAPID)
    |--------------------------------------------------------------------------
    |
    | Digunakan untuk mengirim notifikasi browser saat tab/browser tertutup.
    |
    */

    'webpush' => [
        'public_key' => env('VAPID_PUBLIC_KEY', ''),
        'private_key' => env('VAPID_PRIVATE_KEY', ''),
        'subject' => env('VAPID_SUBJECT', 'mailto:admin@asrama.com'),
    ],

];
