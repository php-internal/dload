<?php

declare(strict_types=1);

namespace Internal\DLoad\Module\Registry\Internal;

use Internal\DLoad\Module\Registry\Record\ReleaseRecord;
use Internal\DLoad\Module\Registry\ReleaseSource;
use Internal\DLoad\Module\Registry\RepositoryId;
use Internal\DLoad\Module\Registry\VersionRegistry;

/**
 * Registry that stores nothing: every listing goes straight to the source.
 *
 * Used when the version database is disabled, so callers never have to check whether it is.
 *
 * @internal
 * @psalm-internal Internal\DLoad
 */
final class PassThroughRegistry implements VersionRegistry
{
    #[\Override]
    public function releases(RepositoryId $id, ReleaseSource $source): \Generator
    {
        foreach ($source->pages() as $page) {
            yield ReleaseRecord::visible($page->releases);
        }
    }

    #[\Override]
    public function attach(RepositoryId $id, string $software): void
    {
        // Nothing to record
    }

    #[\Override]
    public function forget(RepositoryId $id, string $tag): void
    {
        // Nothing is stored
    }
}
