<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Runner;

use Manychois\Composery\Environment\ComposerEnvironment;
use Manychois\Composery\Exception\ComposerNotFoundException;
use Manychois\Composery\Runner\BinaryLocator;
use PHPUnit\Framework\TestCase;

final class BinaryLocatorTest extends TestCase
{
    private string $tmpDir;

    protected function setUp(): void
    {
        $this->tmpDir = \sys_get_temp_dir() . '/composery-test-' . \uniqid();
        \mkdir($this->tmpDir, 0755, true);
    }

    protected function tearDown(): void
    {
        $this->removeDir($this->tmpDir);
    }

    public function testExplicitPathTakesPriority(): void
    {
        $binaryPath = $this->tmpDir . '/my-composer';
        \file_put_contents($binaryPath, '#!/bin/bash');

        $env = new ComposerEnvironment(
            workingDir: $this->tmpDir,
            composerHome: '/nonexistent',
            binaryPath: $binaryPath,
        );

        $locator = new BinaryLocator();
        self::assertSame($binaryPath, $locator->locate($env));
    }

    public function testExplicitPathIgnoredWhenFileDoesNotExist(): void
    {
        $composerHome = $this->tmpDir . '/home';
        \mkdir($composerHome, 0755, true);
        \file_put_contents($composerHome . '/composer', '#!/bin/bash');

        $env = new ComposerEnvironment(
            workingDir: $this->tmpDir,
            composerHome: $composerHome,
            binaryPath: '/nonexistent/composer',
        );

        $locator = new BinaryLocator();
        self::assertSame($composerHome . '/composer', $locator->locate($env));
    }

    public function testComposerHomeResolvesComposerFile(): void
    {
        $composerHome = $this->tmpDir . '/home';
        \mkdir($composerHome, 0755, true);
        \file_put_contents($composerHome . '/composer', '#!/bin/bash');

        $env = new ComposerEnvironment(
            workingDir: $this->tmpDir,
            composerHome: $composerHome,
        );

        $locator = new BinaryLocator();
        self::assertSame($composerHome . '/composer', $locator->locate($env));
    }

    public function testComposerHomeResolvesComposerPhar(): void
    {
        $composerHome = $this->tmpDir . '/home';
        \mkdir($composerHome, 0755, true);
        \file_put_contents($composerHome . '/composer.phar', '#!/bin/bash');

        $env = new ComposerEnvironment(
            workingDir: $this->tmpDir,
            composerHome: $composerHome,
        );

        $locator = new BinaryLocator();
        self::assertSame($composerHome . '/composer.phar', $locator->locate($env));
    }

    public function testWorkingDirectoryComposerPhar(): void
    {
        \file_put_contents($this->tmpDir . '/composer.phar', '#!/bin/bash');

        $env = new ComposerEnvironment(
            workingDir: $this->tmpDir,
            composerHome: '/nonexistent',
        );

        $locator = new NoSystemPathBinaryLocator();
        self::assertSame($this->tmpDir . '/composer.phar', $locator->locate($env));
    }

    public function testThrowsWhenNoBinaryFound(): void
    {
        $env = new ComposerEnvironment(
            workingDir: '/nonexistent',
            composerHome: '/nonexistent',
        );

        $locator = new NoSystemPathBinaryLocator();

        $this->expectException(ComposerNotFoundException::class);
        $locator->locate($env);
    }

    public function testSystemPathResolvesWhenAvailable(): void
    {
        $result = @\exec('which composer 2>/dev/null', $output, $exitCode);
        if ($exitCode !== 0 || $result === false || $result === '') {
            self::markTestSkipped('Composer is not available on the system PATH.');
        }

        $env = new ComposerEnvironment(
            workingDir: '/nonexistent',
            composerHome: '/nonexistent',
        );

        $locator = new BinaryLocator();
        self::assertSame($result, $locator->locate($env));
    }

    private function removeDir(string $dir): void
    {
        if (!\is_dir($dir)) {
            return;
        }
        $items = \scandir($dir);
        if ($items === false) {
            return;
        }
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $dir . '/' . $item;
            if (\is_dir($path)) {
                $this->removeDir($path);
            } else {
                \unlink($path);
            }
        }
        \rmdir($dir);
    }
}
