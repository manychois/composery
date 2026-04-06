<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Command\Options;

use Manychois\Composery\Command\Enum\PreferMode;
use Manychois\Composery\Command\Options\UpdateOptions;
use PHPUnit\Framework\TestCase;

final class UpdateOptionsTest extends TestCase
{
    public function testDefaultsProduceEmptyArgs(): void
    {
        self::assertSame([], (new UpdateOptions())->toArgs());
    }

    public function testNoDev(): void
    {
        $o = new UpdateOptions();
        $o->noDev = true;
        self::assertSame(['--no-dev'], $o->toArgs());
    }

    public function testNoScripts(): void
    {
        $o = new UpdateOptions();
        $o->noScripts = true;
        self::assertSame(['--no-scripts'], $o->toArgs());
    }

    public function testLock(): void
    {
        $o = new UpdateOptions();
        $o->lock = true;
        self::assertSame(['--lock'], $o->toArgs());
    }

    public function testWithDependencies(): void
    {
        $o = new UpdateOptions();
        $o->withDependencies = true;
        self::assertSame(['--with-dependencies'], $o->toArgs());
    }

    public function testWithAllDependencies(): void
    {
        $o = new UpdateOptions();
        $o->withAllDependencies = true;
        self::assertSame(['--with-all-dependencies'], $o->toArgs());
    }

    public function testOptimizeAutoloader(): void
    {
        $o = new UpdateOptions();
        $o->optimizeAutoloader = true;
        self::assertSame(['--optimize-autoloader'], $o->toArgs());
    }

    public function testIgnorePlatformReqs(): void
    {
        $o = new UpdateOptions();
        $o->ignorePlatformReqs = true;
        self::assertSame(['--ignore-platform-reqs'], $o->toArgs());
    }

    public function testDryRun(): void
    {
        $o = new UpdateOptions();
        $o->dryRun = true;
        self::assertSame(['--dry-run'], $o->toArgs());
    }

    public function testPreferDist(): void
    {
        $o = new UpdateOptions();
        $o->prefer = PreferMode::Dist;
        self::assertSame(['--prefer-dist'], $o->toArgs());
    }

    public function testPreferSource(): void
    {
        $o = new UpdateOptions();
        $o->prefer = PreferMode::Source;
        self::assertSame(['--prefer-source'], $o->toArgs());
    }

    public function testAllFlags(): void
    {
        $o = new UpdateOptions();
        $o->noDev = true;
        $o->noScripts = true;
        $o->lock = true;
        $o->withDependencies = true;
        $o->withAllDependencies = true;
        $o->optimizeAutoloader = true;
        $o->ignorePlatformReqs = true;
        $o->dryRun = true;
        $o->prefer = PreferMode::Source;
        self::assertSame([
            '--no-dev',
            '--lock',
            '--with-dependencies',
            '--with-all-dependencies',
            '--optimize-autoloader',
            '--ignore-platform-reqs',
            '--dry-run',
            '--prefer-source',
            '--no-scripts',
        ], $o->toArgs());
    }
}
