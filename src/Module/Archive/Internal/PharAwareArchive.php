<?php

declare(strict_types=1);

namespace Internal\DLoad\Module\Archive\Internal;

use Internal\DLoad\Module\Archive\Exception\ArchiveException;

/**
 * Base class for PharData-based archive handlers
 *
 * Provides common functionality for archives handled by PHP's PharData.
 *
 * ```php
 * // Example implementation of a custom PharData-based archive
 * class CustomPharArchive extends PharAwareArchive
 * {
 *     protected function open(\SplFileInfo $file): \PharData
 *     {
 *         // Custom opening logic
 *         return new \PharData($file->getPathname(), $customFlags);
 *     }
 * }
 *
 * // Usage
 * $archive = new CustomPharArchive(new \SplFileInfo('archive.custom'));
 * foreach ($archive->extract() as $path => $fileInfo) {
 *     // Extract to destination, keeping the archive layout ($path is relative)
 *     yield new \SplFileInfo('/path/to/extract/' . $path);
 * }
 * ```
 *
 * @internal
 */
abstract class PharAwareArchive extends Archive
{
    /** @var \PharData Opened archive instance */
    protected \PharData $archive;

    /**
     * Creates and opens archive
     *
     * @param \SplFileInfo $asset Archive file
     * @throws \LogicException When archive cannot be opened
     */
    public function __construct(\SplFileInfo $asset)
    {
        parent::__construct($asset);
    }

    #[\Override]
    public function extract(): \Generator
    {
        $archive = $this->open($this->asset);
        $archive->isReadable() or throw new ArchiveException(
            \sprintf('Could not open "%s" for reading.', $archive->getPathname()),
        );

        $iterator = new \RecursiveIteratorIterator($archive);

        /** @var \SplFileInfo $file */
        foreach ($iterator as $file) {
            // Path of the entry relative to the archive root, using forward slashes.
            $relativePath = \str_replace('\\', '/', $iterator->getSubPathname());

            /** @var \SplFileInfo|null $fileTo */
            $fileTo = yield $relativePath => $file;

            if ($fileTo instanceof \SplFileInfo) {
                $destination = $fileTo->getRealPath() ?: $fileTo->getPathname();
                $stream = $this->entryStream($relativePath);
                // Without a stream of its own, read the entry via PharFileInfo::getContent(): it holds
                // the entry in memory, but unlike copy() over the phar:// stream, it reliably
                // decompresses entries across platforms.
                match (true) {
                    $stream !== null => $this->copyStream($stream, $destination),
                    $file instanceof \PharFileInfo => \file_put_contents($destination, $file->getContent()),
                    default => \copy($file->getPathname(), $destination),
                };
            }
        }
    }

    #[\Override]
    public function entries(): array
    {
        $archive = $this->open($this->asset);
        $archive->isReadable() or throw new ArchiveException(
            \sprintf('Could not open "%s" for reading.', $archive->getPathname()),
        );

        // Reading the manifest names does not decompress the entries' contents.
        $entries = [];
        $iterator = new \RecursiveIteratorIterator($archive);
        foreach ($iterator as $_) {
            $relativePath = \str_replace('\\', '/', $iterator->getSubPathname());
            $relativePath === '' or $entries[] = $relativePath;
        }

        return $entries;
    }

    /**
     * Opens archive with specific format
     *
     * @param \SplFileInfo $file Archive file
     */
    abstract protected function open(\SplFileInfo $file): \PharData;

    /**
     * A stream URL that reads the entry without holding it in memory, when the format has one.
     *
     * @param string $relativePath Archive-relative path with forward slashes
     */
    protected function entryStream(string $relativePath): ?string
    {
        return null;
    }

    /**
     * Copies chunk by chunk: an entry may be larger than the memory limit.
     */
    private function copyStream(string $source, string $destination): void
    {
        $in = @\fopen($source, 'rb');
        $in === false and throw new ArchiveException(\sprintf('Could not read "%s".', $source));

        try {
            $out = @\fopen($destination, 'wb');
            $out === false and throw new ArchiveException(\sprintf('Could not write "%s".', $destination));

            try {
                \stream_copy_to_stream($in, $out) === false and throw new ArchiveException(
                    \sprintf('Could not copy "%s" to "%s".', $source, $destination),
                );
            } finally {
                \fclose($out);
            }
        } finally {
            \fclose($in);
        }
    }
}
