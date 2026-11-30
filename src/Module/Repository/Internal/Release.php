<?php

declare(strict_types=1);

namespace Internal\DLoad\Module\Repository\Internal;

use Internal\DLoad\Module\Repository\Collection\AssetsCollection;
use Internal\DLoad\Module\Repository\ReleaseInterface;
use Internal\DLoad\Module\Repository\Repository;
use Internal\DLoad\Module\Version\Constraint;
use Internal\DLoad\Module\Version\Version;

/**
 * @internal
 * @psalm-internal Internal\DLoad\Module\Repository
 */
abstract class Release implements ReleaseInterface
{
    protected AssetsCollection $assets;

    /**
     * @param non-empty-string $name Release name.
     * @param non-empty-string $tag Tag the release was made from.
     */
    public function __construct(
        protected Repository $repository,
        protected string $name,
        protected string $tag,
        protected Version $version,
        iterable $assets = [],
    ) {
        $this->assets = AssetsCollection::create($assets);
    }

    #[\Override]
    public function getRepository(): Repository
    {
        return $this->repository;
    }

    #[\Override]
    public function getName(): string
    {
        return $this->name;
    }

    #[\Override]
    public function getTag(): string
    {
        return $this->tag;
    }

    #[\Override]
    public function getVersion(): Version
    {
        return $this->version;
    }

    #[\Override]
    public function getAssets(): AssetsCollection
    {
        return $this->assets;
    }

    #[\Override]
    public function satisfies(Constraint $constraint): bool
    {
        return $constraint->isSatisfiedBy($this->version);
    }
}
