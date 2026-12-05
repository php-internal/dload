<?php

declare(strict_types=1);

namespace Internal\DLoad\Module\HttpClient\Internal;

use Nyholm\Psr7\Response;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\UriInterface;

/**
 * PSR-18 client on PHP's `http` stream wrapper, for hosts without Guzzle or Symfony HttpClient.
 *
 * Does not follow redirects and returns 4xx and 5xx responses as they are. The response body is
 * read from the socket on demand. Honours `http_proxy`, `https_proxy` and `no_proxy`.
 *
 * @internal
 */
final class NativeClient implements ClientInterface
{
    /** CA bundles of common distributions, for a PHP whose OpenSSL looks elsewhere. */
    private const CA_BUNDLES = [
        '/etc/ssl/certs/ca-certificates.crt',
        '/etc/pki/tls/certs/ca-bundle.crt',
        '/etc/ssl/ca-bundle.pem',
        '/etc/ssl/cert.pem',
        '/usr/local/etc/openssl/cert.pem',
        '/opt/homebrew/etc/openssl@3/cert.pem',
        '/usr/local/share/certs/ca-root-nss.crt',
    ];

    /** Statuses whose response carries no body whatever `Content-Length` says. */
    private const NO_BODY = [204, 304];

    /**
     * @param float $timeout Seconds a connection may stay idle before the request fails.
     * @param array<non-empty-string, string> $headers Sent unless the request sets the header itself.
     */
    public function __construct(
        private readonly float $timeout = 30,
        private readonly array $headers = [],
    ) {}

    #[\Override]
    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $uri = $request->getUri()->withFragment('');
        $scheme = \strtolower($uri->getScheme());
        $url = self::target($request, $uri);

        foreach ($this->headers as $name => $value) {
            $request->hasHeader($name) or $request = $request->withHeader($name, $value);
        }
        // HTTP/1.1 keeps the connection alive by default, and the wrapper would wait for the server to close it.
        $request = $request->withHeader('Connection', 'close');

        $http = [
            'method' => $request->getMethod(),
            'protocol_version' => 1.1,
            'follow_location' => 0,
            'ignore_errors' => true,
            'timeout' => $this->timeout,
        ];
        $body = (string) $request->getBody();
        $body === '' or $http['content'] = $body;

        $proxy = self::proxy($uri);
        if ($proxy !== null) {
            $http['proxy'] = $proxy['proxy'];
            // A plain HTTP proxy wants the absolute URI; an HTTPS request goes through a CONNECT tunnel instead.
            $http['request_fulluri'] = $scheme === 'http';
            $proxy['authorization'] === null or $request = $request
                ->withHeader('Proxy-Authorization', $proxy['authorization']);
        }

        $http['header'] = self::headerLines($request);
        $caFile = self::caFile();
        $context = \stream_context_create([
            'http' => $http,
            'ssl' => $caFile === null ? [] : ['cafile' => $caFile],
        ]);

        $error = 'Unknown error';
        \set_error_handler(static function (int $code, string $message) use (&$error): bool {
            $error = $message;
            return true;
        });
        try {
            $stream = \fopen($url, 'rb', false, $context);
        } finally {
            \restore_error_handler();
        }

        $stream === false and throw new NetworkException($request, "Request to {$uri} failed: {$error}");

        return self::response($request, $stream);
    }

    /**
     * Requesting a configured URL is the job of this client; allowing only http and https keeps
     * `fopen()` off the filesystem and other stream wrappers.
     *
     * @psalm-taint-escape ssrf
     * @psalm-taint-escape file
     * @psalm-taint-escape url_component
     * @psalm-taint-escape url_path
     */
    private static function target(RequestInterface $request, UriInterface $uri): string
    {
        $scheme = \strtolower($uri->getScheme());
        $scheme === 'http' || $scheme === 'https' or throw new RequestException(
            $request,
            "Unsupported URI scheme `{$scheme}`: only http and https are allowed.",
        );
        (bool) \ini_get('allow_url_fopen') or throw new RequestException(
            $request,
            'PHP cannot open URLs with allow_url_fopen off: turn it on, or install Guzzle or Symfony HttpClient.',
        );
        // Without its wrapper, fopen() would take the URL for a local path.
        \in_array($scheme, \stream_get_wrappers(), true) or throw new RequestException(
            $request,
            "PHP cannot open {$scheme} URLs: install ext-openssl, Guzzle or Symfony HttpClient.",
        );

        return (string) $uri;
    }

    /**
     * @param resource $stream
     */
    private static function response(RequestInterface $request, $stream): ResponseInterface
    {
        /** @var list<string> $lines */
        $lines = \stream_get_meta_data($stream)['wrapper_data'] ?? [];

        // An interim `100 Continue` or a proxy's answer may come first: the last status line opens the response.
        $start = null;
        foreach ($lines as $i => $line) {
            \str_starts_with($line, 'HTTP/') and $start = $i;
        }

        if ($start === null || !\preg_match('#^HTTP/(\d(?:\.\d)?)\s+(\d{3})(?:\s+(.*))?$#', $lines[$start], $status)) {
            \fclose($stream);
            throw new NetworkException($request, "Malformed response from {$request->getUri()}.");
        }

        $headers = [];
        foreach (\array_slice($lines, $start + 1) as $line) {
            $parts = \explode(':', $line, 2);
            \count($parts) === 2 and $headers[\trim($parts[0])][] = \trim($parts[1]);
        }

        $code = (int) $status[2];
        $length = null;
        $chunked = false;
        foreach ($headers as $name => $values) {
            $name = \strtolower($name);
            $name === 'content-length' and $length = $values[0];
            // The wrapper de-chunks the body, so a `Content-Length` sent alongside no longer counts its bytes.
            $name === 'transfer-encoding' and $chunked = true;
        }
        $chunked and $length = null;

        $size = $length !== null
            && \ctype_digit($length)
            && $request->getMethod() !== 'HEAD'
            && !\in_array($code, self::NO_BODY, true)
                ? \max(0, (int) $length)
                : null;

        return new Response($code, $headers, new NativeStream($stream, $size), $status[1], $status[3] ?? '');
    }

    /**
     * @return list<string>
     */
    private static function headerLines(RequestInterface $request): array
    {
        $lines = [];
        foreach ($request->getHeaders() as $name => $values) {
            foreach ($values as $value) {
                $lines[] = "{$name}: {$value}";
            }
        }

        return $lines;
    }

    /**
     * @return array{proxy: non-empty-string, authorization: non-empty-string|null}|null
     */
    private static function proxy(UriInterface $uri): ?array
    {
        $scheme = \strtolower($uri->getScheme());
        $url = self::env("{$scheme}_proxy");
        if ($url === null || self::bypassesProxy(\strtolower($uri->getHost()))) {
            return null;
        }

        \str_contains($url, '://') or $url = "http://{$url}";
        $parts = \parse_url($url);
        if ($parts === false || !isset($parts['host'])) {
            return null;
        }

        $authorization = isset($parts['user'])
            ? 'Basic ' . \base64_encode(\rawurldecode($parts['user']) . ':' . \rawurldecode($parts['pass'] ?? ''))
            : null;

        return [
            'proxy' => \sprintf('tcp://%s:%d', $parts['host'], $parts['port'] ?? 80),
            'authorization' => $authorization,
        ];
    }

    private static function bypassesProxy(string $host): bool
    {
        foreach (\explode(',', self::env('no_proxy') ?? '') as $entry) {
            $entry = \strtolower(\trim($entry));
            $entry = \ltrim((string) \preg_replace('#:\d+$#', '', $entry), '.');
            if ($entry === '*' || ($entry !== '' && ($host === $entry || \str_ends_with($host, ".{$entry}")))) {
                return true;
            }
        }

        return false;
    }

    /**
     * Reads the lower case name first, then the upper case one, as curl does.
     *
     * @return non-empty-string|null
     */
    private static function env(string $name): ?string
    {
        foreach ([$name, \strtoupper($name)] as $key) {
            $value = \trim((string) \getenv($key));
            if ($value !== '') {
                return $value;
            }
        }

        return null;
    }

    /**
     * Finds a CA bundle when OpenSSL's compiled-in bundle file is missing, as in a statically built PHP.
     *
     * The compiled-in directory is no proof: on RHEL `/etc/ssl/certs` exists but holds no hashed
     * certificates, so only the bundle file and the environment overrides count.
     */
    private static function caFile(): ?string
    {
        // On Windows PHP checks certificates against the system store.
        if (\PHP_OS_FAMILY === 'Windows'
            || !\function_exists('openssl_get_cert_locations')
            || (string) \ini_get('openssl.cafile') !== ''
            || (string) \ini_get('openssl.capath') !== ''
        ) {
            return null;
        }

        /** @var array{default_cert_file: string, default_cert_file_env: string, default_cert_dir_env: string} $locations */
        $locations = \openssl_get_cert_locations();
        if (\getenv($locations['default_cert_file_env']) !== false
            || \getenv($locations['default_cert_dir_env']) !== false
            || \is_file($locations['default_cert_file'])
        ) {
            return null;
        }

        foreach (self::CA_BUNDLES as $bundle) {
            if (\is_readable($bundle)) {
                return $bundle;
            }
        }

        return null;
    }
}
