<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

/**
 * Provides type-safe extraction of values from decoded JSON arrays.
 */
final class JsonParser
{
    /**
     * Extracts a nullable string from a mixed value.
     */
    public static function optionalString(mixed $v): ?string
    {
        return \is_string($v) ? $v : null;
    }

    /**
     * Extracts a nullable bool from a mixed value.
     */
    public static function optionalBool(mixed $v): ?bool
    {
        return \is_bool($v) ? $v : null;
    }

    /**
     * Extracts a nullable int from a mixed value.
     */
    public static function optionalInt(mixed $v): ?int
    {
        return \is_int($v) ? $v : null;
    }

    /**
     * Extracts a list of strings from a mixed value, discarding non-string items.
     *
     * @return list<string>
     */
    public static function stringList(mixed $v): array
    {
        return \is_array($v) ? \array_values(\array_filter($v, \is_string(...))) : [];
    }

    /**
     * Extracts a string-keyed map with string values, discarding non-string entries.
     *
     * @return array<string, string>
     */
    public static function stringMap(mixed $v): array
    {
        if (!\is_array($v)) {
            return [];
        }
        $result = [];
        foreach ($v as $k => $val) {
            if (\is_string($k) && \is_string($val)) {
                $result[$k] = $val;
            }
        }
        return $result;
    }

    /**
     * Extracts a value that is either a string or a list of strings.
     *
     * @return string|list<string>
     */
    public static function stringOrStringList(mixed $v): string|array
    {
        if (\is_string($v)) {
            return $v;
        }
        return self::stringList($v);
    }

    /**
     * Extracts a list of mixed values from a mixed value.
     *
     * @return list<mixed>
     */
    public static function mixedList(mixed $v): array
    {
        return \is_array($v) ? \array_values($v) : [];
    }

    /**
     * Extracts a string-keyed map from a mixed value.
     *
     * @return array<string, mixed>
     */
    public static function mixedMap(mixed $v): array
    {
        if (!\is_array($v)) {
            return [];
        }
        $result = [];
        foreach ($v as $k => $val) {
            if (\is_string($k)) {
                $result[$k] = $val;
            }
        }
        return $result;
    }
}
