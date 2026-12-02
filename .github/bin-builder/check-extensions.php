<?php

declare(strict_types=1);

// Run as a micro binary: argument 1 is the comma-separated list of extensions it must have loaded.
$missing = \array_filter(
    \explode(',', $argv[1] ?? ''),
    static fn(string $extension): bool => $extension !== '' && !\extension_loaded($extension),
);

if ($missing !== []) {
    \fwrite(\STDERR, 'micro.sfx lacks: ' . \implode(', ', $missing) . "\n");
    exit(1);
}

echo 'micro.sfx has: ' . \implode(', ', \get_loaded_extensions()) . "\n";
