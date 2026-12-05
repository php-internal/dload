<?php

/**
 * Runs the whole test suite with Symfony HttpClient as the HTTP client: `composer bin symfony-http-client update` first.
 */

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';
// Composer prepends every autoloader it registers; putting the project's back in front keeps the packages
// both share, such as psr/http-message, at the versions the project resolved.
$project = require \dirname(__DIR__, 2) . '/vendor/autoload.php';
$project->unregister();
$project->register(true);
\putenv('DLOAD_TEST_HTTP_CLIENT=symfony');

return require \dirname(__DIR__, 2) . '/testo.php';
