<?php

declare(strict_types=1);

namespace Internal\DLoad\Module\HttpClient\Internal;

use Internal\DLoad\Info;
use Internal\DLoad\Module\HttpClient\Factory;
use Internal\DLoad\Module\HttpClient\Method;
use Internal\DLoad\Service\Logger;
use Nyholm\Psr7\Request;
use Nyholm\Psr7\Uri;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\UriInterface;

/**
 * @internal
 */
final class NyholmFactoryImpl implements Factory
{
    public function __construct(
        private readonly Logger $logger,
    ) {}

    #[\Override]
    public function uri(string $path, array $query = []): UriInterface
    {
        // Build URI with path and query parameters
        $queryString = \http_build_query($query, '', '&', \PHP_QUERY_RFC3986);
        $uri = \sprintf('%s?%s', $path, $queryString);

        return new Uri($uri);
    }

    #[\Override]
    public function request(
        string|Method $method,
        string|UriInterface $uri,
        array $headers = [],
    ): RequestInterface {
        $this->logger->debug('Request to %s', (string) $uri);
        return new Request(Method::fromString($method)->value, $uri, $headers);
    }

    #[\Override]
    public function client(): ClientInterface
    {
        $client = ClientResolver::resolve('DLoad/' . Info::version());
        $this->logger->debug('HTTP client: %s', $client::class);

        return new RedirectingClient($client);
    }
}
