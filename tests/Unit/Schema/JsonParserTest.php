<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Schema;

use Manychois\Composery\Schema\JsonParser;
use PHPUnit\Framework\TestCase;

final class JsonParserTest extends TestCase
{
    public function testOptionalStringReturnsStringOrNull(): void
    {
        self::assertSame('x', JsonParser::optionalString('x'));
        self::assertNull(JsonParser::optionalString(null));
        self::assertNull(JsonParser::optionalString(1));
        self::assertNull(JsonParser::optionalString(true));
    }

    public function testOptionalBoolReturnsBoolOrNull(): void
    {
        self::assertTrue(JsonParser::optionalBool(true));
        self::assertFalse(JsonParser::optionalBool(false));
        self::assertNull(JsonParser::optionalBool(null));
        self::assertNull(JsonParser::optionalBool(0));
        self::assertNull(JsonParser::optionalBool('true'));
    }

    public function testOptionalIntReturnsIntOrNull(): void
    {
        self::assertSame(42, JsonParser::optionalInt(42));
        self::assertNull(JsonParser::optionalInt(null));
        self::assertNull(JsonParser::optionalInt(3.14));
        self::assertNull(JsonParser::optionalInt('7'));
    }

    public function testStringListFiltersNonStrings(): void
    {
        self::assertSame([], JsonParser::stringList(null));
        self::assertSame([], JsonParser::stringList('not-array'));
        self::assertSame(['a', 'b'], JsonParser::stringList(['a', 2, 'b', null, []]));
    }

    public function testStringMapKeepsStringPairsOnly(): void
    {
        self::assertSame([], JsonParser::stringMap(null));
        self::assertSame([], JsonParser::stringMap([]));
        self::assertSame(['k' => 'v'], JsonParser::stringMap(['k' => 'v', 0 => 'x', 'n' => 1]));
    }

    public function testStringOrStringList(): void
    {
        self::assertSame('MIT', JsonParser::stringOrStringList('MIT'));
        self::assertSame(['a', 'b'], JsonParser::stringOrStringList(['a', 'b', 3]));
    }

    public function testMixedList(): void
    {
        self::assertSame([], JsonParser::mixedList(null));
        self::assertSame([1, 'x'], JsonParser::mixedList([1 => 1, 0 => 'x']));
    }

    public function testMixedMap(): void
    {
        self::assertSame([], JsonParser::mixedMap(null));
        self::assertSame(['a' => 1], JsonParser::mixedMap(['a' => 1, 0 => 'skip']));
    }
}
