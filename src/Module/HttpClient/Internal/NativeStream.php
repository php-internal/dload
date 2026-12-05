<?php

declare(strict_types=1);

namespace Internal\DLoad\Module\HttpClient\Internal;

use Psr\Http\Message\StreamInterface;

/**
 * Read-only body of a {@see NativeClient} response, read from the socket as it is consumed.
 *
 * A stalled or cut connection ends the stream with an exception rather than a silent EOF,
 * so a truncated download never passes for a complete one.
 *
 * @internal
 */
final class NativeStream implements StreamInterface
{
    /** @var resource|null */
    private $stream;

    /** @var int<0, max> */
    private int $position = 0;

    /**
     * @param resource $stream
     * @param int<0, max>|null $size Body length from `Content-Length`, null when the server sent none.
     */
    public function __construct(
        $stream,
        private readonly ?int $size,
    ) {
        $this->stream = $stream;
    }

    #[\Override]
    public function close(): void
    {
        $stream = $this->detach();
        $stream === null or \fclose($stream);
    }

    #[\Override]
    public function detach()
    {
        $stream = $this->stream;
        $this->stream = null;

        return $stream;
    }

    #[\Override]
    public function getSize(): ?int
    {
        return $this->size;
    }

    #[\Override]
    public function tell(): int
    {
        return $this->position;
    }

    #[\Override]
    public function eof(): bool
    {
        // With a known size the socket closing early is not the end: the next read() reports the truncation.
        return $this->stream === null
            || ($this->size !== null ? $this->position >= $this->size : \feof($this->stream));
    }

    #[\Override]
    public function isSeekable(): bool
    {
        return false;
    }

    #[\Override]
    public function seek(int $offset, int $whence = \SEEK_SET): void
    {
        throw new \RuntimeException('The response body is not seekable.');
    }

    #[\Override]
    public function rewind(): void
    {
        throw new \RuntimeException('The response body is not seekable.');
    }

    #[\Override]
    public function isWritable(): bool
    {
        return false;
    }

    #[\Override]
    public function write(string $string): int
    {
        throw new \RuntimeException('The response body is not writable.');
    }

    #[\Override]
    public function isReadable(): bool
    {
        return $this->stream !== null;
    }

    #[\Override]
    public function read(int $length): string
    {
        $this->stream === null and throw new \RuntimeException('The response body is detached.');
        if ($length <= 0 || $this->eof()) {
            $this->checkComplete();
            return '';
        }

        $this->size === null or $length = \min($length, $this->size - $this->position);
        $chunk = \fread($this->stream, $length);
        if ($chunk === false || $chunk === '') {
            (\stream_get_meta_data($this->stream)['timed_out'] ?? false)
            and throw new \RuntimeException('Timed out reading the response body.');
            $chunk === false and throw new \RuntimeException('Failed to read the response body.');
            $this->checkComplete();
        }

        $this->position += \strlen($chunk);

        return $chunk;
    }

    #[\Override]
    public function getContents(): string
    {
        $contents = '';
        while (!$this->eof()) {
            $chunk = $this->read(65536);
            if ($chunk === '') {
                break;
            }
            $contents .= $chunk;
        }
        $this->checkComplete();

        return $contents;
    }

    #[\Override]
    public function getMetadata(?string $key = null)
    {
        if ($this->stream === null) {
            return $key === null ? [] : null;
        }

        $meta = \stream_get_meta_data($this->stream);

        return $key === null ? $meta : ($meta[$key] ?? null);
    }

    #[\Override]
    public function __toString(): string
    {
        return $this->getContents();
    }

    public function __destruct()
    {
        $this->close();
    }

    /**
     * Fails when the connection ended before the `Content-Length` bytes arrived.
     */
    private function checkComplete(): void
    {
        if ($this->size !== null && $this->position < $this->size && ($this->stream === null || \feof($this->stream))) {
            throw new \RuntimeException(\sprintf(
                'The response body ended after %d of %d bytes.',
                $this->position,
                $this->size,
            ));
        }
    }
}
