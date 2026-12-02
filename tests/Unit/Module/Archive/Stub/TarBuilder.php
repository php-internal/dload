<?php

declare(strict_types=1);

namespace Internal\DLoad\Tests\Unit\Module\Archive\Stub;

/**
 * Builds tar archives byte by byte, so a test controls every header field.
 */
final class TarBuilder
{
    private string $data = '';

    public function file(string $name, string $content, string $prefix = ''): self
    {
        return $this->entry($name, '0', $content, $prefix);
    }

    public function directory(string $name): self
    {
        return $this->entry($name, '5', '');
    }

    public function symlink(string $name, string $target): self
    {
        $this->data .= $this->header($name, '2', 0, linkName: $target);
        return $this;
    }

    /**
     * A GNU `L` header carrying the name of the entry that follows.
     */
    public function gnuLongName(string $name): self
    {
        return $this->entry('././@LongLink', 'L', $name . "\0");
    }

    /**
     * A pax `x` header carrying the records for the entry that follows.
     *
     * @param array<string, string> $records
     */
    public function pax(array $records): self
    {
        $data = '';
        foreach ($records as $key => $value) {
            $record = " {$key}={$value}\n";
            // The length counts its own digits.
            $length = \strlen($record) + \strlen((string) \strlen($record));
            $length = \strlen($record) + \strlen((string) $length);
            $data .= $length . $record;
        }

        return $this->entry('PaxHeaders/entry', 'x', $data);
    }

    public function raw(string $bytes): self
    {
        $this->data .= $bytes;
        return $this;
    }

    public function build(bool $terminate = true): string
    {
        return $this->data . ($terminate ? \str_repeat("\0", 1024) : '');
    }

    public function header(string $name, string $type, int $size, string $prefix = '', string $linkName = ''): string
    {
        $header = \str_pad($name, 100, "\0")
            . \sprintf("%07o\0", 0644)
            . \sprintf("%07o\0", 0)
            . \sprintf("%07o\0", 0)
            . \sprintf("%011o\0", $size)
            . \sprintf("%011o\0", 0)
            . \str_repeat(' ', 8)
            . $type
            . \str_pad($linkName, 100, "\0")
            . "ustar\0" . '00'
            . \str_repeat("\0", 32 + 32 + 8 + 8)
            . \str_pad($prefix, 155, "\0");
        $header = \str_pad($header, 512, "\0");

        $checksum = \array_sum(\array_map(\ord(...), \str_split($header)));
        return \substr_replace($header, \sprintf("%06o\0 ", $checksum), 148, 8);
    }

    private function entry(string $name, string $type, string $content, string $prefix = ''): self
    {
        $size = \strlen($content);
        $this->data .= $this->header($name, $type, $size, $prefix)
            . $content
            . \str_repeat("\0", (512 - $size % 512) % 512);
        return $this;
    }
}
