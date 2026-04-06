<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Command\Options;

use Manychois\Composery\Command\Enum\ListFormat;
use Manychois\Composery\Command\Options\OutdatedOptions;
use PHPUnit\Framework\TestCase;

final class OutdatedOptionsTest extends TestCase
{
    public function testDefaultsProduceEmptyArgs(): void
    {
        self::assertSame([], (new OutdatedOptions())->toArgs());
    }

    public function testDirect(): void
    {
        $o = new OutdatedOptions();
        $o->direct = true;
        self::assertSame(['--direct'], $o->toArgs());
    }

    public function testStrict(): void
    {
        $o = new OutdatedOptions();
        $o->strict = true;
        self::assertSame(['--strict'], $o->toArgs());
    }

    public function testMinorOnly(): void
    {
        $o = new OutdatedOptions();
        $o->minorOnly = true;
        self::assertSame(['--minor-only'], $o->toArgs());
    }

    public function testFormatJson(): void
    {
        $o = new OutdatedOptions();
        $o->format = ListFormat::Json;
        self::assertSame(['--format=json'], $o->toArgs());
    }

    public function testFormatTextProducesNoArg(): void
    {
        $o = new OutdatedOptions();
        $o->format = ListFormat::Text;
        self::assertSame([], $o->toArgs());
    }

    public function testAllFlags(): void
    {
        $o = new OutdatedOptions();
        $o->direct = true;
        $o->strict = true;
        $o->minorOnly = true;
        $o->format = ListFormat::Json;
        self::assertSame([
            '--direct',
            '--strict',
            '--minor-only',
            '--format=json',
        ], $o->toArgs());
    }
}
