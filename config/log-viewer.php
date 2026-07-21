<?php

use Opcodes\LogViewer\Enums\SortingMethod;
use Opcodes\LogViewer\Enums\SortingOrder;
use Opcodes\LogViewer\Enums\Theme;
use Opcodes\LogViewer\Http\Middleware\AuthorizeLogViewer;
use Opcodes\LogViewer\Http\Middleware\EnsureFrontendRequestsAreStateful;

return [

    'enabled' => env('LOG_VIEWER_ENABLED', true),

    'api_only' => env('LOG_VIEWER_API_ONLY', false),

    'require_auth_in_production' => true,

    'route_domain' => null,

    'route_path' => 'log-viewer',

    'assets_path' => 'vendor/log-viewer',

    'back_to_system_url' => config('app.url', null),

    'back_to_system_label' => null,

    'timezone' => null,

    'datetime_format' => 'Y-m-d H:i:s',

    'middleware' => [
        'web',
        AuthorizeLogViewer::class,
    ],

    'api_middleware' => [
        EnsureFrontendRequestsAreStateful::class,
        AuthorizeLogViewer::class,
    ],

    'api_stateful_domains' => env('LOG_VIEWER_API_STATEFUL_DOMAINS') ? explode(',', env('LOG_VIEWER_API_STATEFUL_DOMAINS')) : null,

    'hosts' => [
        'local' => [
            'name' => ucfirst(env('APP_ENV', 'local')),
        ],
    ],

    'include_files' => [
        '*.log',
        '**/*.log',

        '/var/log/nginx/*' => 'Nginx',
        '/var/log/php-fpm.log' => 'PHP-FPM',
        '/var/log/php-fpm-slow.log' => 'PHP-FPM Slow',
        '/var/log/supervisor/*' => 'Supervisor',
        '/var/log/horizon.log' => 'Horizon',
        '/var/log/horizon.err.log' => 'Horizon Errors',
    ],

    'exclude_files' => [
        // 'my_secret.log'
    ],

    'hide_unknown_files' => true,

    'shorter_stack_trace_excludes' => [
        '/vendor/symfony/',
        '/vendor/laravel/framework/',
        '/vendor/barryvdh/laravel-debugbar/',
    ],

    'cache_driver' => env('LOG_VIEWER_CACHE_DRIVER', null),

    'cache_key_prefix' => 'lv',

    'lazy_scan_chunk_size_in_mb' => 50,

    'strip_extracted_context' => true,

    'per_page_options' => [10, 25, 50, 100, 250, 500],

    'defaults' => [
        'use_local_storage' => true,

        'folder_sorting_method' => SortingMethod::ModifiedTime,

        'folder_sorting_order' => SortingOrder::Descending,

        'file_sorting_method' => SortingMethod::ModifiedTime,

        'log_sorting_order' => SortingOrder::Descending,

        'per_page' => 25,

        'theme' => Theme::System,

        'shorter_stack_traces' => false,
    ],

    'exclude_ip_from_identifiers' => env('LOG_VIEWER_EXCLUDE_IP_FROM_IDENTIFIERS', false),

    'root_folder_prefix' => 'root',
];
