<?php

declare(strict_types=1);

namespace Internal\DLoad\Tests\Integration\Module\HttpClient\Server;

/**
 * PHP's built-in web server running `router.php` on a free local port.
 *
 * One server serves the whole run; it stops when the process exits.
 */
final class LocalServer
{
    private static ?self $instance = null;

    /** @var resource */
    private $process;

    private function __construct(
        public readonly string $url,
    ) {
        $port = (int) \substr($url, \strrpos($url, ':') + 1);
        // Workers keep a stalled request from blocking the next test; Windows ignores the variable.
        $command = [\PHP_BINARY, '-d', 'display_errors=0', '-S', "127.0.0.1:{$port}", __DIR__ . '/router.php'];
        $process = \proc_open(
            $command,
            [['pipe', 'r'], ['file', \PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null', 'w'], ['file', \PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null', 'w']],
            $pipes,
            null,
            ['PHP_CLI_SERVER_WORKERS' => '4'] + \getenv(),
        );
        \is_resource($process) or throw new \RuntimeException('Failed to start the PHP built-in server.');
        $this->process = $process;

        $deadline = \microtime(true) + 10;
        while (!($socket = @\fsockopen('127.0.0.1', $port, $errno, $error, 0.1))) {
            \microtime(true) < $deadline or throw new \RuntimeException("The PHP built-in server did not start: {$error}");
            \usleep(50_000);
        }
        \fclose($socket);
    }

    public static function url(string $path = ''): string
    {
        self::$instance ??= new self('http://127.0.0.1:' . self::freePort());

        return self::$instance->url . $path;
    }

    public function __destruct()
    {
        \proc_terminate($this->process);
        \proc_close($this->process);
    }

    private static function freePort(): int
    {
        $socket = \stream_socket_server('tcp://127.0.0.1:0') ?: throw new \RuntimeException('No free port.');
        $name = (string) \stream_socket_get_name($socket, false);
        \fclose($socket);

        return (int) \substr($name, \strrpos($name, ':') + 1);
    }
}
