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
        $gz = \gzopen($this->asset->getRealPath() ?: $this->asset->getPathname(), 'rb');
        $gz !== false or throw new ArchiveException(
            \sprintf('Could not open "%s" for reading.', $this->asset->getPathname()),
        );

        try {
            $out = @\fopen($destination, 'wb');
            $out !== false or throw new ArchiveException(\sprintf('Could not write "%s".', $destination));

            try {
                while (!\gzeof($gz)) {
                    $chunk = \gzread($gz, 1024 * 1024);
                    $chunk === false and throw new ArchiveException(
                        \sprintf('Could not decompress "%s".', $this->asset->getFilename()),
                    );
                    \fwrite($out, $chunk);
                }
            } finally {
                \fclose($out);
            }
        } finally {
            \gzclose($gz);
        }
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
