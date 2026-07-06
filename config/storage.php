<?php declare(strict_types=1);
/** Storage Configuration — placeholder */
return [
    'disk'    => $_ENV['FILESYSTEM_DISK'] ?? 'local',
    'path'    => __DIR__ . '/../storage/uploads',
    'max_size_mb' => 50,
    'allowed_types' => ['jpg', 'jpeg', 'png', 'pdf', 'xlsx', 'csv'],
];
