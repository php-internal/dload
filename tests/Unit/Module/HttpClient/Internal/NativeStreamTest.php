<?php

declare(strict_types=1);

namespace Internal\DLoad\Tests\Unit\Module\HttpClient\Internal;

use Internal\DLoad\Module\HttpClient\Internal\NativeStream;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Expect;
use Testo\Test;

#[Test]
#[Covers(NativeStream::class)]
final class NativeStreamTest
{
    public function readsUpToItsSize(): void
    {
        $stream = new NativeStream(self::resource('abcdef'), 6);

        Assert::same($stream->read(4), 'abcd');
        Assert::same($stream->tell(), 4);
        Assert::false($stream->eof());
        Assert::same($stream->read(4), 'ef');
        Assert::true($stream->eof());
        Assert::same($stream->read(4), '');
    }

    /**
     * A size ends the body even when the socket still has bytes: the connection may stay open.
     */
    public function stopsAtItsSizeWhateverFollows(): void
    {
        $stream = new NativeStream(self::resource('abcdef'), 3);

        Assert::same($stream->getContents(), 'abc');
        Assert::true($stream->eof());
    }

    public function readsToTheEndWithoutASize(): void
    {
        $stream = new NativeStream(self::resource('abcdef'), null);

        Assert::null($stream->getSize());
        Assert::same((string) $stream, 'abcdef');
        Assert::true($stream->eof());
    }

    public function failsWhenTheBodyEndsShortOfItsSize(): void
    {
        $stream = new NativeStream(self::resource('abcde'), 10);
        Assert::same($stream->read(8), 'abcde');

        Expect::exception(\RuntimeException::class)->withMessage('The response body ended after 5 of 10 bytes.');

        $stream->read(8);
    }

    public function getContentsFailsWhenTheBodyEndsShortOfItsSize(): void
    {
        $stream = new NativeStream(self::resource('abcde'), 10);

        Expect::exception(\RuntimeException::class)->withMessage('The response body ended after 5 of 10 bytes.');

        $stream->getContents();
    }

    /**
     * Right after the last byte arrives the socket may not report EOF yet; only reading past it does.
     */
    public function doesNotReportEofBeforeTheSizeIsReached(): void
    {
        $resource = self::resource('abc');
        \fread($resource, 3);
        \fread($resource, 1);
        $stream = new NativeStream($resource, 10);

        Assert::false($stream->eof());
    }

    public function isReadOnlyAndNotSeekable(): void
    {
        $stream = new NativeStream(self::resource('abc'), 3);

        Assert::true($stream->isReadable());
        Assert::false($stream->isWritable());
        Assert::false($stream->isSeekable());
    }

    public function rejectsWrites(): void
    {
        Expect::exception(\RuntimeException::class)->withMessage('The response body is not writable.');

        (new NativeStream(self::resource('abc'), 3))->write('x');
    }

    public function rejectsSeeking(): void
    {
        Expect::exception(\RuntimeException::class)->withMessage('The response body is not seekable.');

        (new NativeStream(self::resource('abc'), 3))->seek(0);
    }

    public function rejectsRewinding(): void
    {
        Expect::exception(\RuntimeException::class)->withMessage('The response body is not seekable.');

        (new NativeStream(self::resource('abc'), 3))->rewind();
    }

    public function detachHandsOverTheResource(): void
    {
        $resource = self::resource('abc');
        $stream = new NativeStream($resource, 3);

        Assert::same($stream->detach(), $resource);
        Assert::null($stream->detach());
        Assert::false($stream->isReadable());
        Assert::true($stream->eof());
        Assert::same($stream->getMetadata(), []);
        Assert::null($stream->getMetadata('uri'));
        Assert::true(\is_resource($resource));
    }

    public function readingADetachedStreamFails(): void
    {
        $stream = new NativeStream(self::resource('abc'), 3);
        $stream->detach();

        Expect::exception(\RuntimeException::class)->withMessage('The response body is detached.');

        $stream->read(1);
    }

    public function closeClosesTheResource(): void
    {
        $resource = self::resource('abc');

        (new NativeStream($resource, 3))->close();

        Assert::false(\is_resource($resource));
    }

    public function exposesTheResourceMetadata(): void
    {
        $stream = new NativeStream(self::resource('abc'), 3);

        Assert::same($stream->getMetadata('uri'), 'php://temp');
        Assert::same($stream->getMetadata()['mode'] ?? null, 'w+b');
    }

    /**
     * @return resource Positioned at the start of `$content`.
     */
    private static function resource(string $content)
    {
        $resource = \fopen('php://temp', 'w+b');
        \fwrite($resource, $content);
        \rewind($resource);

        return $resource;
    }
}
