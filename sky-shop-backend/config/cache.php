<?php

return [
    'default' => env('CACHE_DRIVER', 'file'),

    'stores'  => [
        'file' => [
            'type'       => 'File',
            'path'       => runtime_path() . 'cache',
            'prefix'     => 'sp_',
            'expire'     => 0,
            'tag_prefix' => 'tag_',
            'serialize'  => [],
        ],
        'redis' => [
            'type'       => 'redis',
            'host'       => env('REDIS_HOST', '127.0.0.1'),
            'port'       => env('REDIS_PORT', 6379),
            'password'   => env('REDIS_PASSWORD', ''),
            'select'     => env('REDIS_SELECT', 0),
            'timeout'    => 0,
            'persistent' => false,
            'prefix'     => 'sp:',
            'tag_prefix' => 'tag:',
            'serialize'  => [],
        ],
    ],
];
