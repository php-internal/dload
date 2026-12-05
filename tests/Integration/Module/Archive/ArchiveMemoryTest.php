<?php

declare(strict_types=1);

namespace Internal\DLoad\Tests\Integration\Module\Archive;

use Internal\DLoad\Module\Archive\ArchiveFactory;
use Internal\DLoad\Module\Archive\Internal\GzArchive;
use Internal\DLoad\Module\Archive\Internal\TarArchive;
use Internal\DLoad\Module\Archive\Internal\ZipPharArchive;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Core\Exception\SkipTest;
use Testo\Data\DataProvider;
use Testo\Filter\Group;
use Testo\Lifecycle\AfterTest;
use Testo\Lifecycle\BeforeTest;
use Testo\Test;

/**
 * Reading an archive must not hold a whole entry in memory: a RoadRunner binary is larger than
 * the default `memory_limit` of 128M left for a process that embeds DLoad.
 */
#[Test]
#[Group('integration')]
#[Covers(TarArchive::class)]
#[Covers(ZipPharArchive::class)]
#[Covers(GzArchive::class)]
final class ArchiveMemoryTest
{
    private const ENTRY = 'tool-1.0/tool';
    private const LARGE_SIZE = 48 * 1024 * 1024;
    private const MEMORY_LIMIT = '32M';

    /**
     * Runs in a child process with its own `memory_limit`.
     * Arguments: autoload path, archive path, then `entries` or the directory to extract into.
     */
    private const CHILD_SCRIPT = <<<'PHP'
        require $argv[1];
        $archive = (new \Internal\DLoad\Module\Archive\ArchiveFactory())->create(new \SplFileInfo($argv[2]));
        if ($argv[3] === 'entries') {
            echo \implode("\n", $archive->entries());
            return;
        }
        $extractor = $archive->extract();
        while ($extractor->valid()) {
            $destination = $argv[3] . '/' . $extractor->key();
            \is_dir(\dirname($destination)) or \mkdir(\dirname($destination), 0777, true);
            $extractor->send(new \SplFileInfo($destination));
        }
        PHP;

    private string $tempDir;
    private string $payload;

    public static function provideArchiveTypes(): \Generator
    {
        yield 'tar.gz' => ['tar.gz'];
        yield 'tgz' => ['tgz'];
        yield 'tar' => ['tar'];
        yield 'zip' => ['zip'];
    }

    /**
     * Archive types plus a single-file gzip, whose one entry is named after the archive.
     */
    public static function provideLargeArchiveTypes(): \Generator
    {
        yield from self::provideArchiveTypes();
        yield 'gz' => ['gz'];
    }

    #[DataProvider('provideLargeArchiveTypes')]
    public function extractsAnEntryLargerThanTheMemoryLimit(string $type): void
    {
        $archive = $this->buildArchive($type, [self::ENTRY], self::LARGE_SIZE);
        $target = $this->tempDir . '/extracted';

        [$exitCode, $output] = $this->runChild($archive, $target);

        Assert::same($exitCode, 0, 'Extraction under memory_limit=' . self::MEMORY_LIMIT . " failed:\n{$output}");
        $extracted = $target . '/' . self::entryName($type);
        Assert::true(\is_file($extracted), 'The entry should be extracted');
        Assert::same(\filesize($extracted), self::LARGE_SIZE);
        Assert::same(\hash_file('xxh128', $extracted), \hash_file('xxh128', $this->payload));
    }

    #[DataProvider('provideLargeArchiveTypes')]
    public function listsEntriesOfAnArchiveLargerThanTheMemoryLimit(string $type): void
    {
        $archive = $this->buildArchive($type, [self::ENTRY], self::LARGE_SIZE);

        [$exitCode, $output] = $this->runChild($archive, 'entries');

        Assert::same($exitCode, 0, 'Listing under memory_limit=' . self::MEMORY_LIMIT . " failed:\n{$output}");
        Assert::same($output, self::entryName($type));
    }

    /**
     * Whatever extraction stages on disk must not outlive it.
     */
    #[DataProvider('provideArchiveTypes')]
    public function leavesNoFilesBehindAfterExtraction(string $type): void
    {
        $archive = $this->buildArchive($type, ['tool-1.0/a', 'tool-1.0/b'], 1024);
        $target = $this->tempDir . '/extracted';

        $extractor = (new ArchiveFactory())->create(new \SplFileInfo($archive))->extract();
        while ($extractor->valid()) {
            $destination = $target . '/' . $extractor->key();
            \is_dir(\dirname($destination)) or \mkdir(\dirname($destination), 0777, true);
            $extractor->send(new \SplFileInfo($destination));
        }
        unset($extractor);

        $left = $this->listTempDir();
        Assert::same($left, ['archive.' . $type, 'extracted', 'payload'], 'Left behind: ' . \implode(', ', $left));
        Assert::same(\file_get_contents($target . '/tool-1.0/b'), \file_get_contents($this->payload));
    }

    /**
     * A caller may stop iterating once it has found its entry.
     */
    #[DataProvider('provideArchiveTypes')]
    public function leavesNoFilesBehindWhenExtractionIsAbandoned(string $type): void
    {
        $archive = $this->buildArchive($type, ['tool-1.0/a', 'tool-1.0/b'], 1024);
        $extractor = (new ArchiveFactory())->create(new \SplFileInfo($archive))->extract();
        $extractor->current();

        unset($extractor);
        \gc_collect_cycles();

        $left = $this->listTempDir();
        Assert::same($left, ['archive.' . $type, 'payload'], 'Left behind: ' . \implode(', ', $left));
    }

    #[BeforeTest]
    protected function prepare(): void
    {
        $this->tempDir = \dirname(__DIR__, 4) . '/runtime/tests/archive-memory-' . \uniqid();
        \mkdir($this->tempDir, 0777, true);
        $this->payload = $this->tempDir . '/payload';
    }

    #[AfterTest]
    protected function cleanup(): void
    {
        \is_dir($this->tempDir) and $this->removeDirectory($this->tempDir);
    }

    /**
     * @return non-empty-string
     */
    private static function entryName(string $type): string
    {
        return $type === 'gz' ? 'archive' : self::ENTRY;
    }

    /**
     * Builds the archive without PharData: a tar.gz written and reopened by PharData in one
     * process reads back empty entries on Linux. Every entry holds the same payload.
     *
     * @param non-empty-list<non-empty-string> $entries
     * @return non-empty-string
     */
    private function buildArchive(string $type, array $entries, int $size): string
    {
        $this->writePayload($size);
        $path = $this->tempDir . '/archive.' . $type;

        if ($type === 'zip') {
            \class_exists(\ZipArchive::class) or throw new SkipTest('The zip extension is not available');
            $zip = new \ZipArchive();
            $zip->open($path, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
            foreach ($entries as $entry) {
                $zip->addFile($this->payload, $entry);
            }
            $zip->close();
            return $path;
        }

        $out = $type === 'tar' ? \fopen($path, 'wb') : \gzopen($path, 'wb6');
        $write = $type === 'tar' ? \fwrite(...) : \gzwrite(...);

        if ($type === 'gz') {
            $in = \fopen($this->payload, 'rb');
            while (!\feof($in)) {
                $write($out, (string) \fread($in, 1024 * 1024));
            }
            \fclose($in);
            \gzclose($out);
            return $path;
        }

        foreach ($entries as $entry) {
            $write($out, $this->tarHeader($entry, $size));
            $in = \fopen($this->payload, 'rb');
            while (!\feof($in)) {
                $write($out, (string) \fread($in, 1024 * 1024));
            }
            \fclose($in);
            $write($out, \str_repeat("\0", (512 - $size % 512) % 512));
        }
        // Two zero blocks close the archive.
        $write($out, \str_repeat("\0", 1024));

        $type === 'tar' ? \fclose($out) : \gzclose($out);
        return $path;
    }

    /**
     * A repeating random block: incompressible enough to catch a copy held in memory,
     * yet small once gzipped, since the block fits the deflate window.
     */
    private function writePayload(int $size): void
    {
        $block = \random_bytes(16 * 1024);
        $out = \fopen($this->payload, 'wb');
        for ($left = $size; $left > 0; $left -= \strlen($block)) {
            \fwrite($out, \substr($block, 0, $left));
        }
        \fclose($out);
    }

    /**
     * A ustar header block for a regular file.
     */
    private function tarHeader(string $name, int $size): string
    {
        $header = \str_pad($name, 100, "\0")
            . \sprintf("%07o\0", 0755)
            . \sprintf("%07o\0", 0)
            . \sprintf("%07o\0", 0)
            . \sprintf("%011o\0", $size)
            . \sprintf("%011o\0", \time())
            . \str_repeat(' ', 8)
            . '0'
            . \str_repeat("\0", 100)
            . "ustar\0" . '00'
            . \str_repeat("\0", 32 + 32 + 8 + 8 + 155);
        $header = \str_pad($header, 512, "\0");

        // The checksum is summed with its own field read as spaces.
        $checksum = \array_sum(\array_map(\ord(...), \str_split($header)));
        return \substr_replace($header, \sprintf("%06o\0 ", $checksum), 148, 8);
    }

    /**
     * @param string $mode `entries`, or the directory to extract into
     * @return array{int, string} Exit code and the merged stdout/stderr of the child process
     */
    private function runChild(string $archive, string $mode): array
    {
        $process = \proc_open(
            [
                \PHP_BINARY,
                '-d', 'memory_limit=' . self::MEMORY_LIMIT,
                '-r', self::CHILD_SCRIPT,
                '--',
                \dirname(__DIR__, 4) . '/vendor/autoload.php',
                $archive,
                $mode,
            ],
            [1 => ['pipe', 'w'], 2 => ['redirect', 1]],
            $pipes,
        );
        $output = (string) \stream_get_contents($pipes[1]);
        \fclose($pipes[1]);

        return [\proc_close($process), $output];
    }

    /**
     * @return list<string> Sorted names directly inside the test directory
     */
    private function listTempDir(): array
    {
        $names = \array_values(\array_diff(\scandir($this->tempDir), ['.', '..']));
        \sort($names);
        return $names;
    }

    private function removeDirectory(string $dir): void
    {
        $items = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST,
        );
        foreach ($items as $item) {
            $item->isDir() ? \rmdir($item->getPathname()) : \unlink($item->getPathname());
        }
        \rmdir($dir);
    }
}
