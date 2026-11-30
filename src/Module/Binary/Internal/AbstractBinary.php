<?php

declare(strict_types=1);

namespace Internal\DLoad\Module\Binary\Internal;

use Internal\DLoad\Module\Binary\Binary;
use Internal\DLoad\Module\Binary\BinaryVersion;
use Internal\DLoad\Module\Config\Schema\Embed\Binary as BinaryConfig;
use Internal\Path;

/**
 * @internal
 */
abstract class AbstractBinary implements Binary
{
    private ?BinaryVersion $versionOutput = null;

    /**
     * @param non-empty-string $name Binary name
     * @param BinaryConfig $config Original configuration
     * @param BinaryExecutor $executor Binary execution service
     */
    public function __construct(
        protected readonly string $name,
        protected readonly BinaryConfig $config,
        protected readonly BinaryExecutor $executor,
    ) {}

    #[\Override]
    public function getName(): string
    {
        return $this->name;
    }

    #[\Override]
    public function execute(string ...$args): array
    {
        return $this->executor->execute($this->getPath(), ...$args);
    }

    #[\Override]
    public function exists(): bool
    {
        return $this->getPath()->exists();
    }

    #[\Override]
    public function getSize(): ?int
    {
        if (!$this->exists()) {
            return null;
        }

        $size = \filesize((string) $this->getPath());
        return $size === false ? null : $size;
    }

    #[\Override]
    public function getMTime(): ?\DateTimeImmutable
    {
        if (!$this->exists()) {
            return null;
        }

        $mtime = \filemtime((string) $this->getPath());
        if ($mtime === false) {
            return null;
        }

        try {
            return new \DateTimeImmutable('@' . $mtime);
        } catch (\Exception) {
            return null;
        }
    }

    #[\Override]
    public function getVersion(): ?BinaryVersion
    {
        if ($this->versionOutput !== null) {
            return $this->versionOutput;
        }

        if (!$this->exists() || $this->config->versionCommand === null) {
            return null;
        }

        try {
            $arguments = \preg_split('/\s+/', \trim($this->config->versionCommand), -1, \PREG_SPLIT_NO_EMPTY);
            $output = $this->executor->execute($this->getPath(), ...($arguments === false ? [] : $arguments));
            return $this->versionOutput = BinaryVersion::fromBinaryOutput(\implode("\n", $output));
        } catch (\Throwable) {
            return $this->versionOutput = BinaryVersion::empty();
        }
    }

    #[\Override]
    public function getVersionString(): ?string
    {
        // The whole version as printed, with its pre-release and build metadata
        $version = $this->getVersion()?->string;
        return $version === '' ? null : $version;
    }

    #[\Override]
    abstract public function getPath(): Path;
}
