<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Command\Options;

use Manychois\Composery\Command\Options\RemoveOptions;
use PHPUnit\Framework\TestCase;

final class RemoveOptionsTest extends TestCase
{
    public function testDefaultsProduceEmptyArgs(): void
    {
        self::assertSame([], (new RemoveOptions())->toArgs());
    }

    public function testDev(): void
    {
        $o = new RemoveOptions();
        $o->dev = true;
        self::assertSame(['--dev'], $o->toArgs());
    }

    public function testNoUpdate(): void
    {
        $o = new RemoveOptions();
        $o->noUpdate = true;
        self::assertSame(['--no-update'], $o->toArgs());
    }

    public function testNoScripts(): void
    {
        $o = new RemoveOptions();
        $o->noScripts = true;
        self::assertSame(['--no-scripts'], $o->toArgs());
    }

    public function testIgnorePlatformReqs(): void
    {
        $o = new RemoveOptions();
        $o->ignorePlatformReqs = true;
        self::assertSame(['--ignore-platform-reqs'], $o->toArgs());
    }

    public function testDryRun(): void
    {
        $o = new RemoveOptions();
        $o->dryRun = true;
        self::assertSame(['--dry-run'], $o->toArgs());
    }

    public function testAllFlags(): void
    {
        $o = new RemoveOptions();
        $o->dev = true;
        $o->noUpdate = true;
        $o->noScripts = true;
        $o->ignorePlatformReqs = true;
        $o->dryRun = true;
        self::assertSame([
            '--dev',
            '--no-update',
            '--ignore-platform-reqs',
            '--dry-run',
            '--no-scripts',
        ], $o->toArgs());
    }
}
