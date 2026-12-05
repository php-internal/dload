<?php

declare(strict_types=1);

namespace Internal\DLoad\Module\HttpClient;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

/**
 * Reads a PSR-7 stream as a sequence of non-empty chunks.
 *
 * @internal
 */
final class StreamReader
{
    /**
     * Yields the response body chunk by chunk, like {@see self::chunks()}, and fails when it ends
     * short of its size: a connection cut mid-download must not pass for a complete file.
     *
     * A streamed body may not know its size, as with Guzzle; it is then taken from `Content-Length`.
     * A `Content-Encoding` or `Transfer-Encoding` makes that header unrelated to the bytes read,
     * so such a body is not checked.
     *
     * @param null|\Closure(int $loaded, int|null $size, array $info): mixed $progress
     *        Throwing from the closure aborts the read.
     * @return \Generator<int, non-empty-string, mixed, void>
     * @throws \RuntimeException When the body ends before its size.
     */
    public static function body(ResponseInterface $response, ?\Closure $progress = null): \Generator
    {
        $body = $response->getBody();
        $size = $body->getSize();
        // Symfony reports `Content-Length` as the size even of a body it decodes.
        $encoded = $response->hasHeader('Content-Encoding') || $response->hasHeader('Transfer-Encoding');
        if ($size === null && !$encoded) {
            $length = $response->getHeaderLine('Content-Length');
            \ctype_digit($length) and $size = (int) $length;
        }

        $loaded = 0;
        foreach (self::chunks($body, $progress, size: $size) as $chunk) {
            $loaded += \strlen($chunk);
            yield $chunk;
        }

        $encoded || $size === null || $loaded >= $size or throw new \RuntimeException(
            \sprintf('The response body ended after %d of %d bytes.', $loaded, $size),
        );
    }

    /**
     * Yields the stream content chunk by chunk, reporting progress after each one.
     *
     * A stream may report `eof()` as false and still read nothing. That ends the iteration instead
     * of spinning forever, and is what keeps every yielded chunk non-empty.
     *
     * @param null|\Closure(int $loaded, int|null $size, array $info): mixed $progress
     *        Throwing from the closure aborts the read.
     * @param positive-int $chunkSize
     * @param int|null $size Total reported to progress; the stream's own size when null.
     * @return \Generator<int, non-empty-string, mixed, void>
     */
    public static function chunks(
        StreamInterface $stream,
        ?\Closure $progress = null,
        int $chunkSize = 8192,
        ?int $size = null,
    ): \Generator {
        $size ??= $stream->getSize();
        $loaded = 0;

        while (!$stream->eof()) {
            $chunk = $stream->read($chunkSize);
            if ($chunk === '') {
                break;
            }

            $loaded += \strlen($chunk);
            $progress === null or $progress($loaded, $size, []);

            yield $chunk;
        }
    }
}
