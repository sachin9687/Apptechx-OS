<?php declare(strict_types=1);
/** Cache Configuration — placeholder */
return [
    'driver' => $_ENV['CACHE_DRIVER'] ?? 'file',
    'prefix' => $_ENV['CACHE_PREFIX'] ?? 'apptechx_',
    'path'   => __DIR__ . '/../storage/cache',
    'ttl'    => 3600,
];
