<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Command\Options;

use Manychois\Composery\Command\Enum\PreferMode;
use Manychois\Composery\Command\Options\RequireOptions;
use PHPUnit\Framework\TestCase;

final class RequireOptionsTest extends TestCase
{
    public function testDefaultsProduceEmptyArgs(): void
    {
        self::assertSame([], (new RequireOptions())->toArgs());
    }

    public function testDev(): void
    {
        $o = new RequireOptions();
        $o->dev = true;
        self::assertSame(['--dev'], $o->toArgs());
    }

    public function testNoUpdate(): void
    {
        $o = new RequireOptions();
        $o->noUpdate = true;
        self::assertSame(['--no-update'], $o->toArgs());
    }

    public function testNoScripts(): void
    {
        $o = new RequireOptions();
        $o->noScripts = true;
        self::assertSame(['--no-scripts'], $o->toArgs());
    }

    public function testUpdateWithDependencies(): void
    {
        $o = new RequireOptions();
        $o->updateWithDependencies = true;
        self::assertSame(['--update-with-dependencies'], $o->toArgs());
    }

    public function testIgnorePlatformReqs(): void
    {
        $o = new RequireOptions();
        $o->ignorePlatformReqs = true;
        self::assertSame(['--ignore-platform-reqs'], $o->toArgs());
    }

    public function testDryRun(): void
    {
        $o = new RequireOptions();
        $o->dryRun = true;
        self::assertSame(['--dry-run'], $o->toArgs());
    }

    public function testPreferDist(): void
    {
        $o = new RequireOptions();
        $o->prefer = PreferMode::Dist;
        self::assertSame(['--prefer-dist'], $o->toArgs());
    }

    public function testPreferSource(): void
    {
        $o = new RequireOptions();
        $o->prefer = PreferMode::Source;
        self::assertSame(['--prefer-source'], $o->toArgs());
    }

    public function testAllFlags(): void
    {
        $o = new RequireOptions();
        $o->dev = true;
        $o->noUpdate = true;
        $o->noScripts = true;
        $o->updateWithDependencies = true;
        $o->ignorePlatformReqs = true;
        $o->dryRun = true;
        $o->prefer = PreferMode::Dist;
        self::assertSame([
            '--dev',
            '--no-update',
            '--update-with-dependencies',
            '--ignore-platform-reqs',
            '--dry-run',
            '--prefer-dist',
            '--no-scripts',
        ], $o->toArgs());
    }
}
