<?php

declare(strict_types=1);

/**
 * Apptechx Business OS — Web Entry Point
 *
 * All HTTP requests are routed through this single file.
 * No business logic lives here.
 *
 * @package ApptechxOS
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../routes/web.php';

$uri = $_SERVER['REQUEST_URI'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

Router::dispatch($uri, $method);
