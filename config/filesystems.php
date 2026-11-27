<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Disco padrão
    |--------------------------------------------------------------------------
    |
    | Disco usado pelo framework para guardar arquivos. Há o disco "local" e
    | vários discos em nuvem.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Discos
    |--------------------------------------------------------------------------
    |
    | Quantos discos forem necessários, inclusive vários com o mesmo driver.
    | Há exemplos da maioria dos drivers suportados, para referência.
    |
    | Drivers suportados: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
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
            'report' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Links simbólicos
    |--------------------------------------------------------------------------
    |
    | Links simbólicos criados pelo comando `storage:link` do Artisan. As chaves
    | são os caminhos dos links e os valores, os destinos.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
