<?php

declare(strict_types=1);

namespace Internal\DLoad\Tests\Unit\Module\Archive\Internal;

use Internal\DLoad\Module\Archive\Exception\ArchiveException;
use Internal\DLoad\Module\Archive\Internal\GzArchive;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Data\DataProvider;
use Testo\Expect;
use Testo\Lifecycle\AfterTest;
use Testo\Lifecycle\BeforeTest;
use Testo\Test;

#[Covers(GzArchive::class)]
final class GzArchiveTest
{
    private string $workDir;

    /** @var list<string> Paths to remove once the test is done. */
    private array $garbage = [];

    public static function provideArchiveNames(): \Generator
    {
        yield 'lowercase extension' => ['payload.txt.gz', 'payload.txt'];
        yield 'uppercase extension' => ['payload.txt.GZ', 'payload.txt'];
        yield 'no extension to strip' => ['payload', 'payload'];
        yield 'gz inside the name' => ['payload.gz.bin.gz', 'payload.gz.bin'];
    }

    #[Test]
    public function extractLeavesNoDecompressedCopyInTheTempDirectory(): void
    {
        $outputName = 'payload-' . \uniqid() . '.txt';
        $archive = $this->gzArchive($outputName . '.gz', 'compressed content');

        $generator = $archive->extract();
        $generator->current();
        $generator->send(new \SplFileInfo($this->workDir . \DIRECTORY_SEPARATOR . 'unpacked.txt'));

        Assert::false(\is_file(\sys_get_temp_dir() . \DIRECTORY_SEPARATOR . $outputName));
    }

    #[Test]
    public function extractWritesNothingForAnEntryNotSentBack(): void
    {
        $outputName = 'payload-' . \uniqid() . '.txt';
        $archive = $this->gzArchive($outputName . '.gz', 'compressed content');

        $generator = $archive->extract();
        $generator->current();
        $generator->next();

        Assert::false($generator->valid());
        Assert::same(\array_values(\array_diff((array) \scandir($this->workDir), ['.', '..'])), [$outputName . '.gz']);
        Assert::false(\is_file(\sys_get_temp_dir() . \DIRECTORY_SEPARATOR . $outputName));
    }

    #[Test]
    public function extractKeysTheFileByItsArchiveRelativeName(): void
    {
        $archive = $this->gzArchive('payload.txt.gz', 'compressed content');

        $generator = $archive->extract();

        Assert::same($generator->key(), $generator->current()->getFilename());
        Assert::same($generator->key(), 'payload.txt');
    }

    #[Test]
    public function entriesReturnsTheDecompressedNameWithoutTouchingTheStream(): void
    {
        $archive = $this->gzArchive('payload.txt.gz', 'compressed content');

        Assert::same($archive->entries(), ['payload.txt']);
    }

    #[DataProvider('provideArchiveNames')]
    #[Test]
    public function extractStripsTheGzExtensionFromTheOutputName(string $archiveName, string $expectedName): void
    {
        $archive = $this->gzArchive($archiveName, 'compressed content');

        $generator = $archive->extract();

        Assert::same($generator->current()->getFilename(), $expectedName);
    }

    #[Test]
    public function extractCopiesTheFileToTheDestinationSentBack(): void
    {
        $archive = $this->gzArchive('payload.txt.gz', 'compressed content');
        $destination = $this->workDir . \DIRECTORY_SEPARATOR . 'unpacked.txt';

        $generator = $archive->extract();
        $generator->current();
        $generator->send(new \SplFileInfo($destination));

        Assert::true(\is_file($destination));
        Assert::same(\file_get_contents($destination), 'compressed content');
    }

    #[Test]
    public function extractDecompressesEveryMemberOfAConcatenatedArchive(): void
    {
        $archivePath = $this->workDir . \DIRECTORY_SEPARATOR . 'payload.txt.gz';
        \file_put_contents($archivePath, \gzencode('first member, ') . \gzencode('second member'));
        $destination = $this->workDir . \DIRECTORY_SEPARATOR . 'unpacked.txt';

        $generator = (new GzArchive(new \SplFileInfo($archivePath)))->extract();
        $generator->current();
        $generator->send(new \SplFileInfo($destination));

        Assert::same(\file_get_contents($destination), 'first member, second member');
    }

    #[Test]
    public function extractRejectsATruncatedArchive(): never
    {
        $compressed = (string) \gzencode(\random_bytes(64 * 1024));
        $archivePath = $this->workDir . \DIRECTORY_SEPARATOR . 'payload.txt.gz';
        \file_put_contents($archivePath, \substr($compressed, 0, \intdiv(\strlen($compressed), 2)));

        $generator = (new GzArchive(new \SplFileInfo($archivePath)))->extract();
        $generator->current();

        Expect::exception(ArchiveException::class)->withMessage('"payload.txt.gz" is truncated.');

        $generator->send(new \SplFileInfo($this->workDir . \DIRECTORY_SEPARATOR . 'unpacked.txt'));
    }

    #[Test]
    public function extractRejectsACorruptedArchive(): never
    {
        $compressed = (string) \gzencode(\random_bytes(64 * 1024));
        $archivePath = $this->workDir . \DIRECTORY_SEPARATOR . 'payload.txt.gz';
        \file_put_contents($archivePath, \substr_replace($compressed, \str_repeat("\xAA", 64), 40, 64));

        $generator = (new GzArchive(new \SplFileInfo($archivePath)))->extract();
        $generator->current();

        Expect::exception(ArchiveException::class)->withMessage('"payload.txt.gz" is not a valid gzip archive.');

        $generator->send(new \SplFileInfo($this->workDir . \DIRECTORY_SEPARATOR . 'unpacked.txt'));
    }

    #[BeforeTest]
    protected function prepare(): void
    {
        $this->workDir = \sys_get_temp_dir() . \DIRECTORY_SEPARATOR . 'dload-gz-' . \uniqid();
        \mkdir($this->workDir, 0777, true);
        $this->garbage[] = $this->workDir;
    }

    #[AfterTest]
    protected function cleanup(): void
    {
        foreach ($this->garbage as $path) {
            \is_dir($path) ? self::removeDirectory($path) : (\is_file($path) and \unlink($path));
        }

        $this->garbage = [];
    }

    private static function removeDirectory(string $directory): void
    {
        foreach (\array_diff((array) \scandir($directory), ['.', '..']) as $entry) {
            $path = $directory . \DIRECTORY_SEPARATOR . $entry;
            \is_dir($path) ? self::removeDirectory($path) : \unlink($path);
        }

        \rmdir($directory);
    }

    private function gzArchive(string $archiveName, string $content): GzArchive
    {
        $archivePath = $this->workDir . \DIRECTORY_SEPARATOR . $archiveName;
        \file_put_contents($archivePath, (string) \gzencode($content));

        return new GzArchive(new \SplFileInfo($archivePath));
    }
}
