<?php

declare(strict_types=1);

namespace Internal\DLoad\Tests\Unit\Module\Archive\Internal;

use Internal\DLoad\Module\Archive\Exception\ArchiveException;
use Internal\DLoad\Module\Archive\Internal\TarArchive;
use Internal\DLoad\Tests\Unit\Module\Archive\Stub\TarBuilder;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Data\DataProvider;
use Testo\Expect;
use Testo\Lifecycle\AfterTest;
use Testo\Lifecycle\BeforeTest;
use Testo\Test;

#[Covers(TarArchive::class)]
final class TarArchiveTest
{
    /** A tar.gz with `pkg-1.0/bin/app` (`binary\n`), `pkg-1.0/lib/app/libphp.so` and `pkg-1.0/share/app/VERSION.txt`. */
    private const NESTED_TAR_GZ = __DIR__ . '/../../../../Integration/Module/Archive/Fixture/nested.tar.gz';

    private string $workDir;

    public static function provideArchiveNames(): \Generator
    {
        yield 'tar.gz' => ['tool-linux-amd64.tar.gz'];
        yield 'tgz' => ['tool-linux-amd64.tgz'];
        yield 'uppercase tgz' => ['tool-linux-amd64.TGZ'];
        yield 'tar' => ['tool-linux-amd64.tar'];
    }

    #[Test]
    public function constructorValidatesFile(): void
    {
        $file = \Mockery::mock(\SplFileInfo::class);
        $file->allows('isFile')->andReturn(true);
        $file->allows('isReadable')->andReturn(false);
        $file->allows('getFilename')->andReturn('unreadable.tar.gz');

        Expect::exception(\InvalidArgumentException::class)->withMessage('Archive file "unreadable.tar.gz" is not readable.');

        new TarArchive($file);
    }

    #[DataProvider('provideArchiveNames')]
    #[Test]
    public function entriesListsTheArchiveRelativePaths(string $archiveName): void
    {
        $entries = $this->tarArchive($archiveName)->entries();
        \sort($entries);

        Assert::same($entries, ['pkg-1.0/bin/app', 'pkg-1.0/lib/app/libphp.so', 'pkg-1.0/share/app/VERSION.txt']);
    }

    #[DataProvider('provideArchiveNames')]
    #[Test]
    public function extractCopiesTheBinaryToTheDestinationSentBack(string $archiveName): void
    {
        $destination = $this->workDir . \DIRECTORY_SEPARATOR . 'app';

        $extractor = $this->tarArchive($archiveName)->extract();
        while ($extractor->valid() && $extractor->key() !== 'pkg-1.0/bin/app') {
            $extractor->next();
        }
        $extractor->send(new \SplFileInfo($destination));

        Assert::same(\file_get_contents($destination), "binary\n");
    }

    #[Test]
    public function entriesTakeLongNamesFromGnuAndPaxHeaders(): void
    {
        $gnuName = 'pkg/' . \str_repeat('g', 120) . '/tool';
        $paxName = 'pkg/' . \str_repeat('p', 120) . '/tool';
        $tar = (new TarBuilder())
            ->gnuLongName($gnuName)->file('truncated-gnu', 'gnu')
            ->pax(['path' => $paxName, 'mtime' => '0'])->file('truncated-pax', 'pax')
            ->file('after', 'plain')
            ->build();

        $entries = $this->tarFromBytes($tar)->entries();

        Assert::same($entries, [$gnuName, $paxName, 'after']);
    }

    #[Test]
    public function entriesJoinTheUstarPrefixAndDropALeadingDotSlash(): void
    {
        $tar = (new TarBuilder())
            ->file('tool', 'x', prefix: 'pkg-1.0/bin')
            ->file('./pkg-1.0/README', 'y')
            ->build();

        $entries = $this->tarFromBytes($tar)->entries();

        Assert::same($entries, ['pkg-1.0/bin/tool', 'pkg-1.0/README']);
    }

    #[Test]
    public function entriesSkipDirectoriesAndLinks(): void
    {
        $tar = (new TarBuilder())
            ->directory('pkg/')
            ->symlink('pkg/link', 'tool')
            ->file('pkg/tool', 'binary')
            ->build();

        $entries = $this->tarFromBytes($tar)->entries();

        Assert::same($entries, ['pkg/tool']);
    }

    #[Test]
    public function extractCopiesEachEntryAndSkipsTheOnesNotSentBack(): void
    {
        $tar = (new TarBuilder())
            ->file('a', \str_repeat('a', 700))
            ->file('b', 'second')
            ->file('c', \str_repeat('c', 513))
            ->build();
        $extractor = $this->tarFromBytes($tar)->extract();

        $extractor->send(new \SplFileInfo($this->workDir . '/a'));
        $extractor->next();
        Assert::same($extractor->key(), 'c');
        Assert::same($extractor->current()->getFilename(), 'c');
        $extractor->send(new \SplFileInfo($this->workDir . '/c'));

        Assert::false($extractor->valid());
        Assert::same(\file_get_contents($this->workDir . '/a'), \str_repeat('a', 700));
        Assert::same(\file_get_contents($this->workDir . '/c'), \str_repeat('c', 513));
    }

    #[Test]
    public function entriesOfAnEmptyArchiveAreEmpty(): void
    {
        $entries = $this->tarFromBytes((new TarBuilder())->build())->entries();

        Assert::same($entries, []);
    }

    #[Test]
    public function rejectsAHeaderWithAWrongChecksum(): never
    {
        $header = (new TarBuilder())->header('tool', '0', 0);
        $tar = (new TarBuilder())->raw(\substr_replace($header, 'X', 0, 1))->build();

        Expect::exception(ArchiveException::class)->withMessage('"broken.tar" is not a valid tar archive.');

        $this->tarFromBytes($tar, 'broken.tar')->entries();
    }

    #[Test]
    public function rejectsAnArchiveCutInsideAnEntry(): never
    {
        $tar = \substr((new TarBuilder())->file('tool', \str_repeat('x', 2000))->build(terminate: false), 0, 1500);

        Expect::exception(ArchiveException::class)->withMessage('"cut.tar" is truncated.');

        $this->tarFromBytes($tar, 'cut.tar')->entries();
    }

    #[BeforeTest]
    protected function prepare(): void
    {
        $this->workDir = \sys_get_temp_dir() . \DIRECTORY_SEPARATOR . 'dload-tar-' . \uniqid();
        \mkdir($this->workDir, 0777, true);
    }

    #[AfterTest]
    protected function cleanup(): void
    {
        foreach (\array_diff((array) \scandir($this->workDir), ['.', '..']) as $entry) {
            \unlink($this->workDir . \DIRECTORY_SEPARATOR . $entry);
        }

        \rmdir($this->workDir);
    }

    /**
     * Writes the fixture under the given name, decompressed for a plain tar.
     *
     * The bytes are copied rather than built with PharData: a tarball created and reopened within
     * the same process reads its entries back as empty on Linux.
     */
    private function tarArchive(string $archiveName): TarArchive
    {
        $content = (string) \file_get_contents(self::NESTED_TAR_GZ);
        \str_ends_with(\strtolower($archiveName), '.tar') and $content = (string) \gzdecode($content);

        $archivePath = $this->workDir . \DIRECTORY_SEPARATOR . $archiveName;
        \file_put_contents($archivePath, $content);

        return new TarArchive(new \SplFileInfo($archivePath));
    }

    private function tarFromBytes(string $bytes, string $archiveName = 'built.tar'): TarArchive
    {
        $archivePath = $this->workDir . \DIRECTORY_SEPARATOR . $archiveName;
        \file_put_contents($archivePath, $bytes);

        return new TarArchive(new \SplFileInfo($archivePath));
    }
}
