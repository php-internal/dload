<?php

declare(strict_types=1);

namespace Internal\DLoad\Module\Repository\Internal\GitLab\Api;

use Internal\DLoad\Module\Repository\Exception\RateLimitException;
use Internal\DLoad\Module\Repository\Internal\GitLab\Exception\GitLabRateLimitException;
use Internal\DLoad\Module\Repository\Internal\ResponseValidator as BaseValidator;

/**
 * GitLab flavored response validator.
 *
 * @internal
 * @psalm-internal Internal\DLoad\Module\Repository\Internal\GitLab
 */
final class ResponseValidator extends BaseValidator
{
    #[\Override]
    protected function providerName(): string
    {
        return 'GitLab';
    }

    #[\Override]
    protected function defaultTokenEnvVariable(): string
    {
        return 'GITLAB_TOKEN';
    }

    #[\Override]
    protected function repositoryTerm(): string
    {
        return 'project';
    }

    #[\Override]
    protected function isAssetUri(string $uri): bool
    {
        // https://gitlab.com/api/v4/projects/group%2Fproject/releases/v1.0.0/downloads/asset.zip
        return \preg_match('~/releases/[^/?#]+/downloads/~', $uri) === 1;
    }

    #[\Override]
    protected function repositoryFromUri(string $uri): ?string
    {
        // https://gitlab.com/api/v4/projects/group%2Fproject/releases
        $matched = \preg_match('~/projects/([^/?#]+)~', $uri, $matches) === 1;
        if (!$matched) {
            return null;
        }

        $path = \urldecode($matches[1]);

        /** @var non-empty-string|null */
        return $path === '' ? null : $path;
    }

    #[\Override]
    protected function anonymousRateLimit(): ?int
    {
        return null;
    }

    #[\Override]
    protected function authenticatedRateLimit(): ?int
    {
        return null;
    }

    #[\Override]
    protected function instantiateRateLimitException(
        string $message,
        ?string $repository,
        ?\DateTimeImmutable $resetAt,
    ): RateLimitException {
        return new GitLabRateLimitException(
            message: $message,
            repository: $repository,
            resetAt: $resetAt,
        );
    }
}
