<?php

declare(strict_types=1);

namespace Internal\DLoad\Module\Archive\Internal;

use Internal\DLoad\Module\Archive\Exception\ArchiveException;

/**
 * Archive handler for standalone GZ (gzip) compressed files
 *
 * Uses PHP's zlib extension to decompress single gzip-compressed files.
 * The extracted file name is derived by stripping the `.gz` extension.
 *
 * @internal
 */
final class GzArchive extends Archive
{
    private const INPUT_CHUNK = 8192;

    /**
     * @return \Generator<non-empty-string, \SplFileInfo, \SplFileInfo|null, void>
     */
    #[\Override]
    public function extract(): \Generator
    {
        $outputName = $this->outputName();

        // The archive-relative path of a single-file gzip is just the decompressed file name.
        /** @var \SplFileInfo|null $fileTo */
        $fileTo = yield $outputName => new \SplFileInfo($outputName);

        $fileTo instanceof \SplFileInfo and $this->decompressTo($fileTo->getRealPath() ?: $fileTo->getPathname());
    }

    #[\Override]
    public function entries(): array
    {
        // The single decompressed file name — derived without touching the gzip stream.
        return [$this->outputName()];
    }

    private function decompressTo(string $destination): void
    {
        $in = @\fopen($this->asset->getRealPath() ?: $this->asset->getPathname(), 'rb');
        $in !== false or throw new ArchiveException(
            \sprintf('Could not open "%s" for reading.', $this->asset->getPathname()),
        );

        try {
            $out = @\fopen($destination, 'wb');
            $out !== false or throw new ArchiveException(\sprintf('Could not write "%s".', $destination));

            try {
                $size = (int) \filesize($this->asset->getRealPath() ?: $this->asset->getPathname());
                // A gzip file may hold several members back to back; each one is inflated on its own.
                for ($offset = 0; $offset < $size; $offset += $this->inflateMember($in, $offset, $out));
            } finally {
                \fclose($out);
            }
        } finally {
            \fclose($in);
        }
    }

    /**
     * Inflates one gzip member into the output.
     *
     * Not gzread(): it returns a truncated stream as if it ended, and an empty string forever on
     * corrupted data.
     *
     * @param resource $in
     * @param resource $out
     * @return int<1, max> Compressed length of the member
     */
    private function inflateMember($in, int $offset, $out): int
    {
        \fseek($in, $offset);
        $context = \inflate_init(\ZLIB_ENCODING_GZIP);
        $context !== false or throw new ArchiveException('Could not initialize gzip decompression.');

        // A small input chunk bounds the inflated output of one call, even for a highly compressed file.
        while (\inflate_get_status($context) !== \ZLIB_STREAM_END && !\feof($in)) {
            $chunk = @\inflate_add($context, (string) \fread($in, self::INPUT_CHUNK), \ZLIB_SYNC_FLUSH);
            $chunk === false and throw new ArchiveException(
                \sprintf('"%s" is not a valid gzip archive.', $this->asset->getFilename()),
            );
            \fwrite($out, $chunk);
        }

        \inflate_get_status($context) === \ZLIB_STREAM_END or throw new ArchiveException(
            \sprintf('"%s" is truncated.', $this->asset->getFilename()),
        );

        return \max(1, \inflate_get_read_len($context));
    }

    /**
     * Derives the decompressed file name by stripping the `.gz` extension.
     *
     * @return non-empty-string
     */
    private function outputName(): string
    {
        $fileName = $this->asset->getFilename();
        \assert($fileName !== '');
        $outputName = \preg_replace('/\.gz$/i', '', $fileName);

        return $outputName === null || $outputName === '' ? $fileName : $outputName;
    }
}
