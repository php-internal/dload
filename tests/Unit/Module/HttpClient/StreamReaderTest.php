<?php

declare(strict_types=1);

namespace Internal\DLoad\Tests\Unit\Module\HttpClient;

use Internal\DLoad\Module\HttpClient\StreamReader;
use Internal\DLoad\Tests\Unit\Module\HttpClient\Stub\StreamStub;
use Nyholm\Psr7\Response;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Expect;
use Testo\Test;

#[Covers(StreamReader::class)]
final class StreamReaderTest
{
    #[Test]
    public function chunksAreYieldedInOrder(): void
    {
        $stream = new StreamStub(['first', 'second', 'third']);

        $chunks = \iterator_to_array(StreamReader::chunks($stream));

        Assert::same($chunks, ['first', 'second', 'third']);
    }

    #[Test]
    public function drainedStreamYieldsNothing(): void
    {
        $stream = new StreamStub();

        $chunks = \iterator_to_array(StreamReader::chunks($stream));

        Assert::same($chunks, []);
    }

    #[Test]
    public function progressReportsTheCumulativeSizeAgainstTheTotal(): void
    {
        $stream = new StreamStub(['abc', 'de'], size: 5);
        $reports = [];

        $chunks = \iterator_to_array(StreamReader::chunks(
            $stream,
            static function (int $loaded, ?int $size) use (&$reports): void {
                $reports[] = [$loaded, $size];
            },
        ));

        Assert::same($chunks, ['abc', 'de']);
        Assert::same($reports, [[3, 5], [5, 5]]);
    }

    /**
     * An empty read means the stream has nothing left, whatever `eof()` claims. Reading past it
     * would both break the non-empty-chunk contract and, for a stream whose `eof()` never flips,
     * loop forever.
     */
    #[Test]
    public function readingStopsAtTheFirstEmptyChunk(): void
    {
        $stream = new StreamStub(['head', '', 'unreachable']);

        $chunks = \iterator_to_array(StreamReader::chunks($stream));

        Assert::same($chunks, ['head']);
    }

    #[Test]
    public function streamThatNeverReportsEofStillTerminates(): void
    {
        $stream = new StreamStub(['only'], eofWhenDrained: false);

        $chunks = [];
        foreach (StreamReader::chunks($stream) as $chunk) {
            $chunks[] = $chunk;

            # Bail out rather than hang if the generator ever stops terminating on its own.
            if (\count($chunks) > 2) {
                break;
            }
        }

        Assert::same($chunks, ['only']);
    }

    #[Test]
    public function chunkSizeIsPassedToTheStream(): void
    {
        $stream = new StreamStub(['payload']);

        \iterator_to_array(StreamReader::chunks($stream, chunkSize: 16));

        Assert::same($stream->readLengths, [16]);
    }

    #[Test]
    public function bodyTakesTheTotalFromContentLengthWhenTheStreamHasNoSize(): void
    {
        $response = new Response(200, ['Content-Length' => '5'], new StreamStub(['abc', 'de']));

        Assert::same(self::totals($response), [5, 5]);
    }

    #[Test]
    public function bodyPrefersTheStreamSize(): void
    {
        $response = new Response(200, ['Content-Length' => '99'], new StreamStub(['abc', 'de'], size: 5));

        Assert::same(self::totals($response), [5, 5]);
    }

    #[Test]
    public function bodyIgnoresContentLengthOfAnEncodedBody(): void
    {
        $response = new Response(200, ['Content-Length' => '3', 'Content-Encoding' => 'gzip'], new StreamStub(['abc', 'de']));

        Assert::same(self::totals($response), [null, null]);
    }

    #[Test]
    public function bodyFailsWhenItEndsShortOfContentLength(): void
    {
        $response = new Response(200, ['Content-Length' => '10'], new StreamStub(['abc', 'de']));

        Expect::exception(\RuntimeException::class)->withMessage('The response body ended after 5 of 10 bytes.');

        \iterator_to_array(StreamReader::body($response));
    }

    /**
     * Symfony reports `Content-Length` as the size of a body it decodes, so the sizes differ by design.
     */
    #[Test]
    public function bodyDoesNotCheckTheSizeOfAnEncodedBody(): void
    {
        $response = new Response(200, ['Content-Encoding' => 'gzip'], new StreamStub(['abc', 'de'], size: 10));

        Assert::same(\iterator_to_array(StreamReader::body($response)), ['abc', 'de']);
    }

    /**
     * @return list<int|null> The total reported after each chunk.
     */
    private static function totals(Response $response): array
    {
        $totals = [];
        \iterator_to_array(StreamReader::body($response, static function (int $loaded, ?int $size) use (&$totals): void {
            $totals[] = $size;
        }));

        return $totals;
    }
}
