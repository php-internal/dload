<?php

declare(strict_types=1);

namespace Internal\DLoad\Tests\Integration\Module\HttpClient;

use GuzzleHttp\Client as GuzzleClient;
use Internal\DLoad\Info;
use Internal\DLoad\Module\HttpClient\Internal\ClientResolver;
use Internal\DLoad\Module\HttpClient\Internal\NativeClient;
use Internal\DLoad\Module\HttpClient\Internal\NyholmFactoryImpl;
use Internal\DLoad\Module\HttpClient\Method;
use Internal\DLoad\Module\HttpClient\StreamReader;
use Internal\DLoad\Service\Logger;
use Internal\DLoad\Tests\Integration\Module\HttpClient\Server\LocalServer;
use Psr\Http\Client\ClientExceptionInterface;
use Symfony\Component\HttpClient\Psr18Client;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Core\Exception\SkipTest;
use Testo\Expect;
use Testo\Filter\Group;
use Testo\Test;

/**
 * What DLoad expects from whichever HTTP client {@see ClientResolver} picks.
 *
 * The default run covers {@see NativeClient}; `vendor-bin/guzzle/testo.php` and
 * `vendor-bin/symfony-http-client/testo.php` run the same tests with that library installed.
 */
#[Test]
#[Group('integration')]
#[Covers(ClientResolver::class)]
#[Covers(NyholmFactoryImpl::class)]
final class ClientContractTest
{
    private const IMPLEMENTATIONS = [
        'guzzle' => GuzzleClient::class,
        'symfony' => Psr18Client::class,
        'native' => NativeClient::class,
    ];

    private NyholmFactoryImpl $factory;

    public function __construct()
    {
        $this->factory = new NyholmFactoryImpl(new Logger());
    }

    public function resolvesTheExpectedImplementation(): void
    {
        $expected = \getenv('DLOAD_TEST_HTTP_CLIENT') ?: 'native';
        $class = self::IMPLEMENTATIONS[$expected] ?? throw new SkipTest("Unknown DLOAD_TEST_HTTP_CLIENT `{$expected}`.");

        Assert::instanceOf(ClientResolver::resolve('DLoad/test'), $class);
    }

    public function sendsTheUserAgentAndRequestHeaders(): void
    {
        $echo = $this->echo($this->factory->request(Method::Get, LocalServer::url('/echo'), ['X-Token' => 'secret']));

        Assert::same($echo['headers']['user-agent'], 'DLoad/' . Info::version());
        Assert::same($echo['headers']['x-token'], 'secret');
    }

    public function sendsTheRequestBody(): void
    {
        $request = $this->factory->request(Method::Post, LocalServer::url('/echo'), ['Content-Type' => 'application/json']);
        $request->getBody()->write('{"plugins":[]}');

        $echo = $this->echo($request);

        Assert::same($echo['method'], 'POST');
        Assert::same($echo['body'], '{"plugins":[]}');
    }

    public function returnsErrorStatusesInsteadOfThrowing(): void
    {
        $response = $this->send(Method::Get, '/status/404');

        Assert::same($response->getStatusCode(), 404);
        Assert::same((string) $response->getBody(), 'status 404');
    }

    public function followsRedirects(): void
    {
        $echo = $this->echo($this->factory->request(Method::Get, LocalServer::url('/redirect?to=/echo?from=redirect')));

        Assert::same($echo['uri'], '/echo?from=redirect');
    }

    public function streamsALargeBodyWithItsSize(): void
    {
        $size = 5 * 1024 * 1024;
        $response = $this->send(Method::Get, "/bytes?size={$size}");

        $loaded = 0;
        $reported = null;
        foreach (StreamReader::body($response, static function (int $now, ?int $total) use (&$reported): void {
            $reported = $total;
        }) as $chunk) {
            $loaded += \strlen($chunk);
        }

        Assert::same($loaded, $size);
        Assert::same($reported, $size);
    }

    public function failsOnADownloadCutShort(): void
    {
        $response = $this->send(Method::Get, '/truncated');

        Expect::exception(\RuntimeException::class);

        \iterator_to_array(StreamReader::body($response));
    }

    public function readsABodyWithoutContentLength(): void
    {
        $response = $this->send(Method::Get, '/bytes?size=100000&unsized');

        Assert::same(\strlen((string) $response->getBody()), 100000);
    }

    public function failsWhenTheServerIsUnreachable(): void
    {
        Expect::exception(ClientExceptionInterface::class);

        $this->factory->client()->sendRequest($this->factory->request(Method::Get, $this->closedPortUrl()));
    }

    private function send(Method $method, string $path): \Psr\Http\Message\ResponseInterface
    {
        return $this->factory->client()->sendRequest($this->factory->request($method, LocalServer::url($path)));
    }

    /**
     * @return array{method: string, uri: string, headers: array<string, string>, body: string}
     */
    private function echo(\Psr\Http\Message\RequestInterface $request): array
    {
        $response = $this->factory->client()->sendRequest($request);
        Assert::same($response->getStatusCode(), 200);

        return \json_decode((string) $response->getBody(), true, 512, \JSON_THROW_ON_ERROR);
    }

    private function closedPortUrl(): string
    {
        $socket = \stream_socket_server('tcp://127.0.0.1:0') ?: throw new \RuntimeException('No free port.');
        $name = (string) \stream_socket_get_name($socket, false);
        \fclose($socket);

        return "http://{$name}/";
    }
}
