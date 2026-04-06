<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Command\Options;

use Manychois\Composery\Command\Enum\PreferMode;
use Manychois\Composery\Command\Options\InstallOptions;
use PHPUnit\Framework\TestCase;

final class InstallOptionsTest extends TestCase
{
    public function testDefaultsProduceEmptyArgs(): void
    {
        self::assertSame([], (new InstallOptions())->toArgs());
    }

    public function testNoDev(): void
    {
        $o = new InstallOptions();
        $o->noDev = true;
        self::assertSame(['--no-dev'], $o->toArgs());
    }

    public function testNoScripts(): void
    {
        $o = new InstallOptions();
        $o->noScripts = true;
        self::assertSame(['--no-scripts'], $o->toArgs());
    }

    public function testNoAutoloader(): void
    {
        $o = new InstallOptions();
        $o->noAutoloader = true;
        self::assertSame(['--no-autoloader'], $o->toArgs());
    }

    public function testNoProgress(): void
    {
        $o = new InstallOptions();
        $o->noProgress = true;
        self::assertSame(['--no-progress'], $o->toArgs());
    }

    public function testOptimizeAutoloader(): void
    {
        $o = new InstallOptions();
        $o->optimizeAutoloader = true;
        self::assertSame(['--optimize-autoloader'], $o->toArgs());
    }

    public function testClassmapAuthoritative(): void
    {
        $o = new InstallOptions();
        $o->classmapAuthoritative = true;
        self::assertSame(['--classmap-authoritative'], $o->toArgs());
    }

    public function testIgnorePlatformReqs(): void
    {
        $o = new InstallOptions();
        $o->ignorePlatformReqs = true;
        self::assertSame(['--ignore-platform-reqs'], $o->toArgs());
    }

    public function testDryRun(): void
    {
        $o = new InstallOptions();
        $o->dryRun = true;
        self::assertSame(['--dry-run'], $o->toArgs());
    }

    public function testPreferDist(): void
    {
        $o = new InstallOptions();
        $o->prefer = PreferMode::Dist;
        self::assertSame(['--prefer-dist'], $o->toArgs());
    }

    public function testPreferSource(): void
    {
        $o = new InstallOptions();
        $o->prefer = PreferMode::Source;
        self::assertSame(['--prefer-source'], $o->toArgs());
    }

    public function testPreferNone(): void
    {
        $o = new InstallOptions();
        $o->prefer = PreferMode::None;
        self::assertSame([], $o->toArgs());
    }

    public function testAllFlags(): void
    {
        $o = new InstallOptions();
        $o->noDev = true;
        $o->noScripts = true;
        $o->noAutoloader = true;
        $o->noProgress = true;
        $o->optimizeAutoloader = true;
        $o->classmapAuthoritative = true;
        $o->ignorePlatformReqs = true;
        $o->dryRun = true;
        $o->prefer = PreferMode::Dist;
        self::assertSame([
            '--no-dev',
            '--no-autoloader',
            '--no-progress',
            '--optimize-autoloader',
            '--classmap-authoritative',
            '--ignore-platform-reqs',
            '--dry-run',
            '--prefer-dist',
            '--no-scripts',
        ], $o->toArgs());
    }
}
