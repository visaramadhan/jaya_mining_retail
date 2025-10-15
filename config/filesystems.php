<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application. Just store away!
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Here you may configure as many filesystem "disks" as you wish, and you
    | may even configure multiple disks of the same driver. Defaults have
    | been set up for each driver as an example of the required values.
    |
    | Supported Drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
            'throw' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
        ],

        'foto_produk' => [
            'driver' => 'local',
            'root' => storage_path('app/public/foto_produk'),
            'url' => env('APP_URL').'/storage/foto_produk/',
            'visibility' => 'public',
        ],

        'foto_aksesoris' => [
            'driver' => 'local',
            'root' => storage_path('app/public/foto_aksesoris'),
            'url' => env('APP_URL').'/storage/foto_aksesoris/',
            'visibility' => 'public',
        ],

        'foto_sewa' => [
            'driver' => 'local',
            'root' => storage_path('app/public/foto_sewa'),
            'url' => env('APP_URL').'/storage/foto_sewa/',
            'visibility' => 'public',
        ],

        'foto_jual' => [
            'driver' => 'local',
            'root' => storage_path('app/public/foto_jual'),
            'url' => env('APP_URL').'/storage/foto_jual/',
            'visibility' => 'public',
        ],

        'foto_service' => [
            'driver' => 'local',
            'root' => storage_path('app/public/foto_service'),
            'url' => env('APP_URL').'/storage/foto_service/',
            'visibility' => 'public',
        ],

        'foto_kalibrasi' => [
            'driver' => 'local',
            'root' => storage_path('app/public/foto_kalibrasi'),
            'url' => env('APP_URL').'/storage/foto_kalibrasi/',
            'visibility' => 'public',
        ],

        'foto_pengembalian_sewa' => [
            'driver' => 'local',
            'root' => storage_path('app/public/foto_pengembalian_sewa'),
            'url' => env('APP_URL').'/storage/foto_pengembalian_sewa/',
            'visibility' => 'public',
        ],

        'foto_reimburse' => [
            'driver' => 'local',
            'root' => storage_path('app/public/foto_reimburse'),
            'url' => env('APP_URL').'/storage/foto_reimburse/',
            'visibility' => 'public',
        ],

        'file_tugas' => [
            'driver' => 'local',
            'root' => storage_path('app/public/file_tugas'),
            'url' => env('APP_URL').'/storage/file_tugas/',
            'visibility' => 'public',
        ],

        'file_proposal_jasa' => [
            'driver' => 'local',
            'root' => storage_path('app/public/file_proposal_jasa'),
            'url' => env('APP_URL').'/storage/file_proposal_jasa/',
            'visibility' => 'public',
        ],

        'dokumen' => [
            'driver' => 'local',
            'root' => storage_path('app/public/dokumen'),
            'url' => env('APP_URL').'/storage/dokumen/',
            'visibility' => 'public',
        ],

        'dokumen_purchasing_order' => [
            'driver' => 'local',
            'root' => storage_path('app/public/dokumen_purchasing_order'),
            'url' => env('APP_URL').'/storage/dokumen_purchasing_order/',
            'visibility' => 'public',
        ],

        'brosur_produk' => [
            'driver' => 'local',
            'root' => storage_path('app/public/brosur_produk'),
            'url' => env('APP_URL').'/storage/brosur_produk/',
            'visibility' => 'public',
        ],

        'penawaran' => [
            'driver' => 'local',
            'root' => storage_path('app/public/penawaran'),
            'url' => env('APP_URL').'/storage/penawaran/',
            'visibility' => 'public',
        ],

        'bukti_reimburse' => [
            'driver' => 'local',
            'root' => storage_path('app/public/bukti_reimburse'),
            'url' => env('APP_URL').'/storage/bukti_reimburse/',
            'visibility' => 'public',
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
