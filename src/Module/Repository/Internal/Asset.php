<?php

declare(strict_types=1);

namespace Internal\DLoad\Module\Repository\Internal;

use Internal\DLoad\Module\Common\Architecture;
use Internal\DLoad\Module\Common\OperatingSystem;
use Internal\DLoad\Module\Repository\AssetInterface;
use Internal\DLoad\Module\Repository\ReleaseInterface;

/**
 * @internal
 * @psalm-internal Internal\DLoad\Module\Repository
 */
abstract class Asset implements AssetInterface
{
    /**
     * @param non-empty-string $name
     * @param non-empty-string $uri
     */
    public function __construct(
        protected ReleaseInterface $release,
        protected string $name,
        protected string $uri,
        protected ?OperatingSystem $os,
        protected ?Architecture $arch,
    ) {}

    #[\Override]
    public function getRelease(): ReleaseInterface
    {
        return $this->release;
    }

    #[\Override]
    public function getOperatingSystem(): ?OperatingSystem
    {
        return $this->os;
    }

    #[\Override]
    public function getArchitecture(): ?Architecture
    {
        return $this->arch;
    }

    #[\Override]
    public function getName(): string
    {
        return $this->name;
    }

    #[\Override]
    public function getUri(): string
    {
        return $this->uri;
    }
}
