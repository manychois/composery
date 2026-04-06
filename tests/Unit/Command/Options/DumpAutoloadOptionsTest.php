<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Command\Options;

use Manychois\Composery\Command\Options\DumpAutoloadOptions;
use PHPUnit\Framework\TestCase;

final class DumpAutoloadOptionsTest extends TestCase
{
    public function testDefaultsProduceEmptyArgs(): void
    {
        self::assertSame([], (new DumpAutoloadOptions())->toArgs());
    }

    public function testNoDev(): void
    {
        $o = new DumpAutoloadOptions();
        $o->noDev = true;
        self::assertSame(['--no-dev'], $o->toArgs());
    }

    public function testOptimize(): void
    {
        $o = new DumpAutoloadOptions();
        $o->optimize = true;
        self::assertSame(['--optimize'], $o->toArgs());
    }

    public function testClassmapAuthoritative(): void
    {
        $o = new DumpAutoloadOptions();
        $o->classmapAuthoritative = true;
        self::assertSame(['--classmap-authoritative'], $o->toArgs());
    }

    public function testNoScripts(): void
    {
        $o = new DumpAutoloadOptions();
        $o->noScripts = true;
        self::assertSame(['--no-scripts'], $o->toArgs());
    }

    public function testAllFlags(): void
    {
        $o = new DumpAutoloadOptions();
        $o->noDev = true;
        $o->optimize = true;
        $o->classmapAuthoritative = true;
        $o->noScripts = true;
        self::assertSame([
            '--no-dev',
            '--optimize',
            '--classmap-authoritative',
            '--no-scripts',
        ], $o->toArgs());
    }
}
