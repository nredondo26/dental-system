<?php

return [
    'dsn' => env('SENTRY_LARAVEL_DSN'),
    'release' => trim(exec('git log --pretty="%h" -n1 HEAD 2>/dev/null') ?: 'dev'),
    'traces_sample_rate' => (float) env('SENTRY_LARAVEL_TRACES_SAMPLE_RATE', 0.2),
    'send_default_pii' => false,
    'breadcrumbs' => [
        'logs' => true,
        'sql_queries' => true,
        'sql_bindings' => true,
        'queue_info' => true,
        'command_info' => true,
        'http_client_requests' => true,
    ],
];
