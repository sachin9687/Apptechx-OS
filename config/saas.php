<?php declare(strict_types=1);
/** SaaS / Multi-Tenancy Configuration — placeholder */
return [
    'tenant_driver'   => $_ENV['TENANT_DRIVER']   ?? 'database',
    'central_domain'  => $_ENV['CENTRAL_DOMAIN']  ?? 'apptechx.com',
    'plans' => [
        'starter'      => ['price' => 0,    'users' => 3,   'storage_gb' => 1],
        'professional' => ['price' => 29,   'users' => 25,  'storage_gb' => 20],
        'enterprise'   => ['price' => 99,   'users' => null, 'storage_gb' => 100],
    ],
];
