<?php

declare(strict_types=1);

namespace Internal\DLoad\Module\Binary;

use Internal\DLoad\Module\Version\PreRelease;
use Internal\DLoad\Module\Version\Version;

/**
 * Represents a binary version parsed from command output.
 *
 * @internal
 */
final class BinaryVersion extends Version
{
    /**
     * Resolves the version from binary command output.
     *
     * @param string $output Output from binary execution
     * @return static Extracted version
     */
    public static function fromBinaryOutput(string $output): static
    {
        // Try to extract version using semantic version pattern
        $version = \preg_match(self::outputVersionPattern(), $output, $matches)
            ? $matches[1] . ($matches[2] ?? '') . ($matches[3] ?? '')
            : self::extractVersionWithFallbacks($output);

        if ($version === null) {
            return self::empty();
        }

        \assert($version !== '');

        return self::fromVersionString($version);
    }

    /**
     * Pattern to extract semantic version (X.Y.Z, or more parts like X.Y.Z.W) from text.
     * Only a pre-release may follow the number right away, like `2.0.0rc1`: another word glued to it,
     * like `1.2.3_amd64`, is not a part of the version. Nor is a lone `a` or `b`: like the `c` of
     * OpenSSL's `1.1.1c`, it is a patch letter, not an alpha or a beta.
     *
     * @return non-empty-string
     */
    private static function outputVersionPattern(): string
    {
        return '/(?:version:?\s*)?(?:v(?:er(?:sion)?)?\.?\s*)?' . parent::VERSION_SEMVER_NUMBER_PATTERN
            . '((?:[-+]|(?=(?![ab](?![a-z]|[._-]?\d))' . PreRelease::wordPattern() . '))[\w.-]+)?'
            . '(' . parent::buildPattern() . ')?/i';
    }

    /**
     * Attempts to extract version using various fallback patterns.
     *
     * @param string $output Output from binary execution
     * @return non-empty-string|null Extracted version or null if no version found
     */
    private static function extractVersionWithFallbacks(string $output): ?string
    {
        // Fallback pattern for partial semver (e.g., "2.0")
        if (\preg_match('/version:?\s*(\d+\.\d+)/i', $output, $matches)) {
            \assert($matches[1] !== '');
            return $matches[1];
        }

        // Fallback pattern for simple digits-only version (e.g., "2", "15")
        if (\preg_match('/version:?\s*(\d+)/i', $output, $matches)) {
            \assert($matches[1] !== '');
            return $matches[1];
        }

        // Fallback pattern for 'libprotoc 30.2'
        if (\preg_match('/^[\w-]+\s+v?(\d+(?:\\.\d+){0,2})/i', $output, $matches)) {
            \assert($matches[1] !== '');
            return $matches[1];
        }

        // No version could be extracted
        return null;
    }
}
