<?php

declare(strict_types=1);

namespace Internal\DLoad\Module\Archive\Internal;

use Internal\DLoad\Module\Archive\Exception\ArchiveException;

/**
 * Archive handler for TAR archives, plain or gzipped (`.tar`, `.tar.gz`, `.tgz`)
 *
 * Reads the archive as a stream, one entry at a time, so an entry larger than the memory limit
 * can be extracted. Regular files are yielded; directories, links and devices are skipped.
 *
 * ```php
 * $archive = new TarArchive(new \SplFileInfo('package.tar.gz'));
 * $extractor = $archive->extract();
 * while ($extractor->valid()) {
 *     // Extract to destination, keeping the archive layout ($path is relative)
 *     $extractor->send(new \SplFileInfo('/tmp/extract/' . $extractor->key()));
 * }
 * ```
 *
 * @internal
 */
final class TarArchive extends Archive
{
    private const BLOCK = 512;
    private const CHUNK = 1024 * 1024;
    private const GZIP_MAGIC = "\x1f\x8b";

    /** Type flags of entries holding file contents: regular and contiguous files. */
    private const REGULAR = ['0', "\0", '7'];

    #[\Override]
    public function extract(): \Generator
    {
        $stream = $this->open();
        try {
            while (($entry = $this->nextEntry($stream)) !== null) {
                [$path, $size] = $entry;

                /** @var \SplFileInfo|null $fileTo */
                $fileTo = yield $path => new \SplFileInfo($path);

                $fileTo instanceof \SplFileInfo
                    ? $this->copy($stream, $size, $fileTo->getRealPath() ?: $fileTo->getPathname())
                    : $this->skip($stream, $size);
                $this->skip($stream, $this->padding($size));
            }
        } finally {
            \fclose($stream);
        }
    }

    #[\Override]
    public function entries(): array
    {
        $stream = $this->open();
        try {
            $entries = [];
            while (($entry = $this->nextEntry($stream)) !== null) {
                $entries[] = $entry[0];
                $this->skip($stream, $entry[1] + $this->padding($entry[1]));
            }

            return $entries;
        } finally {
            \fclose($stream);
        }
    }

    /**
     * @return resource Stream of the plain tar, decompressed on the fly when gzipped
     */
    private function open()
    {
        $path = $this->asset->getRealPath() ?: $this->asset->getPathname();

        $stream = @\fopen($path, 'rb');
        $stream === false and throw new ArchiveException(\sprintf('Could not open "%s" for reading.', $path));
        $magic = \fread($stream, 2);
        if ($magic !== self::GZIP_MAGIC) {
            \rewind($stream);
            return $stream;
        }

        \fclose($stream);
        \extension_loaded('zlib') or throw new ArchiveException(
            \sprintf('Could not read "%s": gzipped archives need the zlib extension.', $path),
        );
        $stream = @\fopen('compress.zlib://' . $path, 'rb');
        $stream === false and throw new ArchiveException(\sprintf('Could not open "%s" for reading.', $path));

        return $stream;
    }

    /**
     * Reads headers up to the next regular file and leaves the stream at its contents.
     *
     * Applies the long names of GNU (`L`) and pax (`x`) headers to the entry that follows them.
     *
     * @param resource $stream
     * @return array{non-empty-string, int<0, max>}|null Archive-relative path and size, null at the end
     */
    private function nextEntry($stream): ?array
    {
        $longName = null;
        $paxSize = null;

        while (true) {
            $header = $this->read($stream, self::BLOCK, allowEnd: true);
            if ($header === '' || \trim($header, "\0") === '') {
                return null;
            }
            $this->assertChecksum($header);

            $type = $header[156];
            $size = $this->parseSize(\substr($header, 124, 12));

            if ($type === 'L') {
                $longName = \rtrim($this->read($stream, $size), "\0");
                $this->skip($stream, $this->padding($size));
                continue;
            }

            if ($type === 'x') {
                $pax = $this->parsePax($this->read($stream, $size));
                $this->skip($stream, $this->padding($size));
                $longName = $pax['path'] ?? $longName;
                $paxSize = isset($pax['size']) ? (int) $pax['size'] : $paxSize;
                continue;
            }

            $size = $paxSize ?? $size;
            $path = $this->normalizePath($longName ?? $this->headerName($header));
            $longName = $paxSize = null;

            if (!\in_array($type, self::REGULAR, true) || $path === '') {
                $this->skip($stream, $size + $this->padding($size));
                continue;
            }

            return [$path, \max(0, $size)];
        }
    }

    private function headerName(string $header): string
    {
        $name = \rtrim(\substr($header, 0, 100), "\0");
        if (\substr($header, 257, 5) !== 'ustar') {
            return $name;
        }

        $prefix = \rtrim(\substr($header, 345, 155), "\0");
        return $prefix === '' ? $name : $prefix . '/' . $name;
    }

    /**
     * Archive-relative path with forward slashes and no leading `./` or `/`.
     */
    private function normalizePath(string $path): string
    {
        $path = \str_replace('\\', '/', $path);
        while (\str_starts_with($path, './')) {
            $path = \substr($path, 2);
        }

        return \ltrim($path, '/');
    }

    /**
     * An octal number, or a base-256 one when the high bit of the first byte is set (GNU, > 8 GiB).
     *
     * @return int<0, max>
     */
    private function parseSize(string $field): int
    {
        if ((\ord($field[0]) & 0x80) === 0) {
            return \max(0, (int) \octdec(\trim($field, "\0 ")));
        }

        $size = \ord($field[0]) & 0x7F;
        for ($i = 1; $i < \strlen($field); ++$i) {
            $size = ($size << 8) | \ord($field[$i]);
        }

        return \max(0, $size);
    }

    /**
     * Records of a pax header: `<length> <key>=<value>\n`.
     *
     * @return array<string, string>
     */
    private function parsePax(string $data): array
    {
        $records = [];
        $offset = 0;
        while ($offset < \strlen($data)) {
            $space = \strpos($data, ' ', $offset);
            if ($space === false) {
                break;
            }

            $length = (int) \substr($data, $offset, $space - $offset);
            if ($length <= 0) {
                break;
            }

            $record = \substr($data, $space + 1, $length - ($space - $offset) - 2);
            [$key, $value] = \explode('=', $record, 2) + [1 => ''];
            $records[$key] = $value;
            $offset += $length;
        }

        return $records;
    }

    /**
     * The checksum sums the header bytes with its own field read as spaces.
     */
    private function assertChecksum(string $header): void
    {
        $expected = (int) \octdec(\trim(\substr($header, 148, 8), "\0 "));
        $actual = 0;
        foreach (\count_chars(\substr_replace($header, '        ', 148, 8), 1) as $byte => $count) {
            $actual += $byte * $count;
        }

        $actual === $expected or throw new ArchiveException(
            \sprintf('"%s" is not a valid tar archive.', $this->asset->getFilename()),
        );
    }

    /**
     * @return int<0, 511>
     */
    private function padding(int $size): int
    {
        return (self::BLOCK - $size % self::BLOCK) % self::BLOCK;
    }

    /**
     * @param resource $stream
     */
    private function read($stream, int $length, bool $allowEnd = false): string
    {
        if ($length === 0) {
            return '';
        }

        $data = '';
        while (\strlen($data) < $length && !\feof($stream)) {
            $chunk = \fread($stream, $length - \strlen($data));
            if ($chunk === false || $chunk === '') {
                break;
            }
            $data .= $chunk;
        }

        ($data === '' && $allowEnd) || \strlen($data) === $length or throw new ArchiveException(
            \sprintf('"%s" is truncated.', $this->asset->getFilename()),
        );

        return $data;
    }

    /**
     * @param resource $stream
     */
    private function skip($stream, int $length): void
    {
        for ($left = $length; $left > 0; $left -= self::CHUNK) {
            $this->read($stream, \min($left, self::CHUNK));
        }
    }

    /**
     * Copies the entry contents chunk by chunk: an entry may be larger than the memory limit.
     *
     * @param resource $stream
     */
    private function copy($stream, int $size, string $destination): void
    {
        $out = @\fopen($destination, 'wb');
        $out === false and throw new ArchiveException(\sprintf('Could not write "%s".', $destination));

        try {
            $copied = \stream_copy_to_stream($stream, $out, $size);
        } finally {
            \fclose($out);
        }

        $copied === $size or throw new ArchiveException(
            \sprintf('"%s" is truncated.', $this->asset->getFilename()),
        );
    }
}
