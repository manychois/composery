<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Command\Options;

use Manychois\Composery\Command\Enum\ListFormat;
use Manychois\Composery\Command\Options\ShowOptions;
use PHPUnit\Framework\TestCase;

final class ShowOptionsTest extends TestCase
{
    public function testDefaultsProduceEmptyArgs(): void
    {
        self::assertSame([], (new ShowOptions())->toArgs());
    }

    public function testInstalledOnly(): void
    {
        $o = new ShowOptions();
        $o->installedOnly = true;
        self::assertSame(['--installed'], $o->toArgs());
    }

    public function testSelfExclude(): void
    {
        $o = new ShowOptions();
        $o->selfExclude = true;
        self::assertSame(['--no-self'], $o->toArgs());
    }

    public function testFormatJson(): void
    {
        $o = new ShowOptions();
        $o->format = ListFormat::Json;
        self::assertSame(['--format=json'], $o->toArgs());
    }

    public function testFormatTextProducesNoArg(): void
    {
        $o = new ShowOptions();
        $o->format = ListFormat::Text;
        self::assertSame([], $o->toArgs());
    }

    public function testAllFlags(): void
    {
        $o = new ShowOptions();
        $o->installedOnly = true;
        $o->selfExclude = true;
        $o->format = ListFormat::Json;
        self::assertSame([
            '--installed',
            '--no-self',
            '--format=json',
        ], $o->toArgs());
    }
}
