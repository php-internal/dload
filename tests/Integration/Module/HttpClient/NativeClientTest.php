<?php

declare(strict_types=1);

namespace Internal\DLoad\Tests\Integration\Module\HttpClient;

use Internal\DLoad\Module\HttpClient\Internal\CaBundle;
use Internal\DLoad\Module\HttpClient\Internal\NativeClient;
use Internal\DLoad\Module\HttpClient\Internal\NativeStream;
use Internal\DLoad\Module\HttpClient\Internal\NetworkException;
use Internal\DLoad\Module\HttpClient\Internal\RequestException;
use Internal\DLoad\Tests\Integration\Module\HttpClient\Server\LocalServer;
use Nyholm\Psr7\Request;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Expect;
use Testo\Filter\Group;
use Testo\Lifecycle\AfterTest;
use Testo\Test;

#[Test]
#[Group('integration')]
#[Covers(NativeClient::class)]
#[Covers(NativeStream::class)]
#[Covers(CaBundle::class)]
#[Covers(NetworkException::class)]
#[Covers(RequestException::class)]
final class NativeClientTest
{
    private const PROXY_VARIABLES = ['http_proxy', 'HTTP_PROXY', 'no_proxy', 'NO_PROXY'];

    /** @var array<string, string|false> */
    private array $environment = [];

    #[AfterTest]
    public function restoreEnvironment(): void
    {
        foreach ($this->environment as $name => $value) {
            \putenv($value === false ? $name : "{$name}={$value}");
        }
    }

    public function doesNotFollowRedirects(): void
    {
        $response = (new NativeClient())->sendRequest(new Request('GET', LocalServer::url('/redirect?to=/echo')));

        Assert::same($response->getStatusCode(), 302);
        Assert::same($response->getHeaderLine('Location'), '/echo');
    }

    public function requestHeadersOverrideTheDefaults(): void
    {
        $client = new NativeClient(headers: ['User-Agent' => 'default', 'X-Default' => 'kept']);

        $echo = $this->echo($client, new Request('GET', LocalServer::url('/echo'), ['User-Agent' => 'custom']));

        Assert::same($echo['headers']['user-agent'], 'custom');
        Assert::same($echo['headers']['x-default'], 'kept');
    }

    public function failsOnABodyShorterThanItsContentLength(): void
    {
        $response = (new NativeClient())->sendRequest(new Request('GET', LocalServer::url('/truncated')));

        Expect::exception(\RuntimeException::class)->withMessage('The response body ended after 10 of 1000 bytes.');

        $response->getBody()->getContents();
    }

    public function failsWhenTheConnectionStalls(): void
    {
        $response = (new NativeClient(timeout: 0.5))->sendRequest(new Request('GET', LocalServer::url('/stall?seconds=2')));
        $body = $response->getBody();

        Expect::exception(\RuntimeException::class)->withMessage('Timed out reading the response body.');

        while (!$body->eof()) {
            $body->read(1024);
        }
    }

    public function headResponseHasNoSize(): void
    {
        $response = (new NativeClient())->sendRequest(new Request('HEAD', LocalServer::url('/bytes?size=1000')));

        Assert::same($response->getHeaderLine('Content-Length'), '1000');
        Assert::null($response->getBody()->getSize());
        Assert::same((string) $response->getBody(), '');
    }

    public function rejectsANonHttpScheme(): void
    {
        Expect::exception(RequestException::class);

        (new NativeClient())->sendRequest(new Request('GET', 'file:///etc/passwd'));
    }

    public function rejectsAUriWithoutScheme(): void
    {
        Expect::exception(RequestException::class);

        (new NativeClient())->sendRequest(new Request('GET', 'composer.json'));
    }

    public function failsWhenTheHostIsUnknown(): void
    {
        Expect::exception(NetworkException::class);

        (new NativeClient(timeout: 5))->sendRequest(new Request('GET', 'http://dload-test.invalid/'));
    }

    public function sendsAPlainRequestThroughTheProxy(): void
    {
        $this->setEnv('http_proxy', LocalServer::url());

        $echo = $this->echo(new NativeClient(), new Request('GET', 'http://dload-test.invalid/echo'));

        Assert::same($echo['uri'], 'http://dload-test.invalid/echo');
    }

    public function sendsProxyCredentials(): void
    {
        $this->setEnv('HTTP_PROXY', \str_replace('http://', 'http://user:p%40ss@', LocalServer::url()));

        $echo = $this->echo(new NativeClient(), new Request('GET', 'http://dload-test.invalid/echo'));

        Assert::same($echo['headers']['proxy-authorization'], 'Basic ' . \base64_encode('user:p@ss'));
    }

    public function bypassesTheProxyForNoProxyHosts(): void
    {
        $this->setEnv('http_proxy', 'http://127.0.0.1:1');
        $this->setEnv('no_proxy', 'example.com, .127.0.0.1');

        $echo = $this->echo(new NativeClient(), new Request('GET', LocalServer::url('/echo')));

        Assert::same($echo['uri'], '/echo');
    }

    /**
     * @return array{method: string, uri: string, headers: array<string, string>, body: string}
     */
    private function echo(NativeClient $client, Request $request): array
    {
        $response = $client->sendRequest($request);
        Assert::same($response->getStatusCode(), 200);

        return \json_decode((string) $response->getBody(), true, 512, \JSON_THROW_ON_ERROR);
    }

    private function setEnv(string $name, string $value): void
    {
        if ($this->environment === []) {
            foreach (self::PROXY_VARIABLES as $variable) {
                $this->environment[$variable] = \getenv($variable);
                \putenv($variable);
            }
        }

        \putenv("{$name}={$value}");
    }
}
