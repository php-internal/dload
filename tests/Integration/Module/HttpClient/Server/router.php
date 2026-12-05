<?php

/**
 * Router for `php -S`: each path plays one kind of server behaviour.
 */

declare(strict_types=1);

$path = \parse_url($_SERVER['REQUEST_URI'], \PHP_URL_PATH);
\parse_str((string) \parse_url($_SERVER['REQUEST_URI'], \PHP_URL_QUERY), $query);

switch (true) {
    case $path === '/echo':
        \header('Content-Type: application/json');
        echo \json_encode([
            'method' => $_SERVER['REQUEST_METHOD'],
            'uri' => $_SERVER['REQUEST_URI'],
            'headers' => \array_change_key_case(\getallheaders(), \CASE_LOWER),
            'body' => \file_get_contents('php://input'),
        ]);
        break;

    case \preg_match('#^/status/(\d{3})$#', $path, $m) === 1:
        \http_response_code((int) $m[1]);
        echo "status {$m[1]}";
        break;

    case $path === '/redirect':
        \http_response_code((int) ($query['status'] ?? 302));
        \header('Location: ' . ($query['to'] ?? '/echo'));
        break;

    case $path === '/bytes':
        $size = (int) $query['size'];
        isset($query['unsized']) or \header("Content-Length: {$size}");
        // The built-in server would send a body to HEAD too.
        $_SERVER['REQUEST_METHOD'] === 'HEAD' and $size = 0;
        for ($sent = 0; $sent < $size; $sent += $chunk) {
            $chunk = \min(65536, $size - $sent);
            echo \str_repeat('x', $chunk);
            \flush();
        }
        break;

    case $path === '/truncated':
        // The server promises more than it sends, then closes the connection.
        \header('Content-Length: 1000');
        echo \str_repeat('x', 10);
        break;

    case $path === '/stall':
        \header('Content-Length: 10');
        echo 'xxxxx';
        \flush();
        \sleep((int) ($query['seconds'] ?? 3));
        echo 'xxxxx';
        break;

    default:
        \http_response_code(404);
        echo 'not found';
}
