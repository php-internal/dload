<?php

declare(strict_types=1);

namespace Internal\DLoad\Module\Binary\Internal;

use Internal\DLoad\Module\Binary\Binary;
use Internal\DLoad\Module\Binary\BinaryProvider;
use Internal\DLoad\Module\Common\FileSystem\FS;
use Internal\DLoad\Module\Common\OperatingSystem;
use Internal\DLoad\Module\Config\Schema\Embed\Binary as BinaryConfig;
use Internal\Path;

/**
 * Provider implementation for binary instances.
 *
 * @internal
 */
final class BinaryProviderImpl implements BinaryProvider
{
    public function __construct(
        private readonly OperatingSystem $operatingSystem,
        private readonly BinaryExecutor $executor,
    ) {}

    #[\Override]
    public function getLocalBinary(Path|string $destinationPath, BinaryConfig $config, ?string $name = null): ?Binary
    {
        if (!FS::isFileName($config->name)) {
            return null;
        }

        // Get binary path
        $binaryPath = $this->buildBinaryPath($destinationPath, $config);

        // Create binary instance
        $binary = new LocalBinary(
            name: $name ?? $config->name,
            config: $config,
            executor: $this->executor,
            path: $binaryPath,
        );

        // Return binary only if it exists
        return $binary->exists() ? $binary : null;
    }

    #[\Override]
    public function getGlobalBinary(BinaryConfig $config, ?string $name = null): ?Binary
    {
        $name ??= $config->name;
        if (!FS::isFileName($name)) {
            return null;
        }

        $binary = new GlobalBinary(
            name: $name,
            config: $config,
            executor: $this->executor,
        );

        // Return binary only if it exists
        return $binary->exists() ? $binary : null;
    }

    /**
     * Builds the path to a binary without checking if it exists.
     *
     * @param Path|non-empty-string $destinationPath Directory path
     * @param BinaryConfig $config Binary configuration
     * @internal
     */
    private function buildBinaryPath(Path|string $destinationPath, BinaryConfig $config): Path
    {
        return Path::create($destinationPath)
            ->join("{$config->name}{$this->operatingSystem->getBinaryExtension()}");
    }
}
