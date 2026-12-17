<?php

namespace App\Support\Translation;

/**
 * Writes a nested array of strings as a lang file in the project's style.
 */
class PhpArrayExporter
{
    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function export(array $data): string
    {
        if ($data === []) {
            return "<?php\n\nreturn [];\n";
        }

        $entries = [];

        foreach ($data as $key => $value) {
            $entries[] = '    '.self::key($key).self::value($value, 1);
        }

        $separator = collect($data)->contains(fn (mixed $value): bool => is_array($value)) ? ",\n\n" : ",\n";

        return "<?php\n\nreturn [\n".implode($separator, $entries).",\n];\n";
    }

    private static function value(mixed $value, int $depth): string
    {
        if (! is_array($value)) {
            return self::string((string) $value);
        }

        $isList = array_is_list($value);
        $indent = str_repeat('    ', $depth + 1);
        $lines = [];

        foreach ($value as $key => $item) {
            $lines[] = $indent.($isList ? '' : self::key($key)).self::value($item, $depth + 1).',';
        }

        return "[\n".implode("\n", $lines)."\n".str_repeat('    ', $depth).']';
    }

    private static function key(int|string $key): string
    {
        return (is_int($key) ? (string) $key : self::string($key)).' => ';
    }

    private static function string(string $value): string
    {
        return "'".str_replace(['\\', "'"], ['\\\\', "\\'"], $value)."'";
    }
}
