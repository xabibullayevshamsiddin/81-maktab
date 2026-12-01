<?php

// Vercel'da fayl tizimi faqat o'qish uchun; media bazada saqlanadi.
$onVercel = isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || getenv('VERCEL');
$mediaDriver = strtolower(trim((string) env('MEDIA_DRIVER', $onVercel ? 'db' : '')));
$useMediaDatabase = $mediaDriver === 'db';
$s3Bucket = env('AWS_BUCKET');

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
            'driver'     => $useMediaDatabase ? 'media-db' : env('PUBLIC_FILESYSTEM_DRIVER', $s3Bucket ? 's3' : 'local'),
            // media-db diskida ildiz yo'l kerak emas — fayllar bazada saqlanadi.
            // Local va Render uchun moslashuvchan:
            // Agar public/storage oddiy papka bo'lsa (Local OSPanel), o'sha joyga yozadi.
            // Agar Render muhiti bo'lsa (symlink bo'lmasa), storage/app/public ga yozadi.
            'root'       => $useMediaDatabase || $s3Bucket ? '' : (file_exists(public_path('storage')) && !is_link(public_path('storage')) ? public_path('storage') : storage_path('app/public')),
            'url'        => $useMediaDatabase
                ? rtrim((string) env('APP_URL'), '/').'/media'
                : env('PUBLIC_FILESYSTEM_URL', env('AWS_URL') ?: (env('APP_URL') ? rtrim((string) env('APP_URL'), '/').'/storage' : null)),
            'visibility' => 'public',
            'key'        => env('AWS_ACCESS_KEY_ID'),
            'secret'     => env('AWS_SECRET_ACCESS_KEY'),
            'region'     => env('AWS_DEFAULT_REGION'),
            'bucket'     => env('AWS_BUCKET'),
            'endpoint'   => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw'      => false,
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
