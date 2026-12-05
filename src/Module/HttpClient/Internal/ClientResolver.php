<?php

declare(strict_types=1);

namespace Internal\DLoad\Module\HttpClient\Internal;

use GuzzleHttp\Client as GuzzleClient;
use Nyholm\Psr7\Factory\Psr17Factory;
use Psr\Http\Client\ClientInterface;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpClient\Psr18Client;

/**
 * Picks the HTTP client the host has installed: Guzzle, then Symfony HttpClient, then {@see NativeClient}.
 *
 * Every client returned leaves redirects and 4xx/5xx responses to the caller, streams the response
 * body, and fails a connection idle for {@see self::TIMEOUT} seconds.
 *
 * @internal
 */
final class ClientResolver
{
    private const TIMEOUT = 30;

    /**
     * @param non-empty-string $userAgent
     */
    public static function resolve(string $userAgent): ClientInterface
    {
        return match (true) {
            // Guzzle 6 has no PSR-18 support.
            \class_exists(GuzzleClient::class) && \is_a(GuzzleClient::class, ClientInterface::class, true) => self::guzzle($userAgent),
            \class_exists(Psr18Client::class) => self::symfony($userAgent),
            default => new NativeClient(self::TIMEOUT, ['User-Agent' => $userAgent]),
        };
    }

    private static function guzzle(string $userAgent): ClientInterface
    {
        // `sendRequest()` itself turns off redirects and the exceptions on 4xx/5xx.
        // `stream` sends every request through Guzzle's StreamHandler, where `timeout` limits each read.
        // Without `allow_url_fopen` curl handles it instead, and there `timeout` would cap the whole download.
        $idle = (bool) \ini_get('allow_url_fopen')
            ? ['timeout' => self::TIMEOUT]
            : ['connect_timeout' => self::TIMEOUT, 'curl' => [\CURLOPT_LOW_SPEED_LIMIT => 1, \CURLOPT_LOW_SPEED_TIME => self::TIMEOUT]];

        return new GuzzleClient($idle + [
            'stream' => true,
            // Guzzle leaves finding the CA bundle to OpenSSL, which a statically built PHP may point nowhere.
            'verify' => CaBundle::find() ?? true,
            'headers' => ['User-Agent' => $userAgent],
        ]);
    }

    private static function symfony(string $userAgent): ClientInterface
    {
        $psr17 = new Psr17Factory();

        return new Psr18Client(HttpClient::create([
            'timeout' => self::TIMEOUT,
            'max_redirects' => 0,
            'cafile' => CaBundle::find(),
            'headers' => ['User-Agent' => $userAgent],
        ]), $psr17, $psr17);
    }
}
