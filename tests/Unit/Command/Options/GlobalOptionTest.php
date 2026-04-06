<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Command\Options;

use Manychois\Composery\Command\Options\AbstractGlobalOption;
use PHPUnit\Framework\TestCase;

final class GlobalOptionTest extends TestCase
{
    public function testDefaultsProduceEmptyArgs(): void
    {
        self::assertSame([], $this->createOption()->toArgs());
    }

    public function testHelp(): void
    {
        $o = $this->createOption();
        $o->help = true;
        self::assertSame(['--help'], $o->toArgs());
    }

    public function testNoCache(): void
    {
        $o = $this->createOption();
        $o->noCache = true;
        self::assertSame(['--no-cache'], $o->toArgs());
    }

    public function testNoPlugins(): void
    {
        $o = $this->createOption();
        $o->noPlugins = true;
        self::assertSame(['--no-plugins'], $o->toArgs());
    }

    public function testNoScripts(): void
    {
        $o = $this->createOption();
        $o->noScripts = true;
        self::assertSame(['--no-scripts'], $o->toArgs());
    }

    public function testProfile(): void
    {
        $o = $this->createOption();
        $o->profile = true;
        self::assertSame(['--profile'], $o->toArgs());
    }

    public function testQuiet(): void
    {
        $o = $this->createOption();
        $o->quiet = true;
        self::assertSame(['--quiet'], $o->toArgs());
    }

    public function testVerbose(): void
    {
        $o = $this->createOption();
        $o->verbose = true;
        self::assertSame(['--verbose'], $o->toArgs());
    }

    public function testVersion(): void
    {
        $o = $this->createOption();
        $o->version = true;
        self::assertSame(['--version'], $o->toArgs());
    }

    public function testWorkingDir(): void
    {
        $o = $this->createOption();
        $o->workingDir = '/path/to/project';
        self::assertSame(['--working-dir="/path/to/project"'], $o->toArgs());
    }

    public function testWorkingDirEscapesQuotes(): void
    {
        $o = $this->createOption();
        $o->workingDir = '/path/to/"my project"';
        self::assertSame(['--working-dir="/path/to/\"my project\""'], $o->toArgs());
    }

    public function testWorkingDirEscapesBackslashes(): void
    {
        $o = $this->createOption();
        $o->workingDir = 'C:\\Users\\test\\project';
        self::assertSame(['--working-dir="C:\\\\Users\\\\test\\\\project"'], $o->toArgs());
    }

    public function testWorkingDirNullProducesNoArg(): void
    {
        $o = $this->createOption();
        $o->workingDir = null;
        self::assertSame([], $o->toArgs());
    }

    public function testAllGlobalFlags(): void
    {
        $o = $this->createOption();
        $o->help = true;
        $o->noCache = true;
        $o->noPlugins = true;
        $o->noScripts = true;
        $o->profile = true;
        $o->quiet = true;
        $o->verbose = true;
        $o->version = true;
        $o->workingDir = '/tmp/test';
        self::assertSame([
            '--help',
            '--no-cache',
            '--no-plugins',
            '--no-scripts',
            '--profile',
            '--quiet',
            '--verbose',
            '--version',
            '--working-dir="/tmp/test"',
        ], $o->toArgs());
    }

    private function createOption(): AbstractGlobalOption
    {
        return new class extends AbstractGlobalOption {
        };
    }
}
