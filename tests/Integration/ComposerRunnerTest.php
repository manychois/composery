<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Integration;

use Manychois\Composery\Command\Options\InstallOptions;
use Manychois\Composery\Environment\ComposerEnvironment;
use Manychois\Composery\Runner\ComposerRunner;
use Manychois\Composery\Runner\OutputLine;
use Manychois\Composery\Runner\OutputSource;
use PHPUnit\Framework\TestCase;

final class ComposerRunnerTest extends TestCase
{
    private static string $binaryPath;

    public static function setUpBeforeClass(): void
    {
        self::$binaryPath = __DIR__ . '/composer';
        if (!\is_file(self::$binaryPath)) {
            self::markTestSkipped('Integration test composer binary not found at ' . self::$binaryPath);
        }
    }

    public function testVersionBlocking(): void
    {
        $env = new ComposerEnvironment(
            workingDir: \sys_get_temp_dir(),
            binaryPath: self::$binaryPath,
        );
        $runner = new ComposerRunner($env);

        $options = new InstallOptions();
        $options->version = true;

        $gen = $runner->stream('install', [], $options);
        foreach ($gen as $_) {
        }
        $result = $gen->getReturn();

        self::assertTrue($result->successful());
        self::assertSame(0, $result->exitCode());
        self::assertStringContainsString('Composer version', $result->output());
        self::assertGreaterThan(0.0, $result->duration());
    }

    public function testVersionStreaming(): void
    {
        $env = new ComposerEnvironment(
            workingDir: \sys_get_temp_dir(),
            binaryPath: self::$binaryPath,
        );
        $runner = new ComposerRunner($env);

        $options = new InstallOptions();
        $options->version = true;

        $lines = [];
        $gen = $runner->stream('install', [], $options);
        foreach ($gen as $line) {
            self::assertInstanceOf(OutputLine::class, $line);
            self::assertInstanceOf(OutputSource::class, $line->source);
            self::assertIsFloat($line->timestamp);
            $lines[] = $line;
        }
        $result = $gen->getReturn();

        self::assertTrue($result->successful());
        self::assertNotEmpty($lines);

        $versionFound = false;
        foreach ($lines as $line) {
            if (\str_contains($line->content, 'Composer version')) {
                $versionFound = true;
                break;
            }
        }
        self::assertTrue($versionFound, 'Expected a line containing "Composer version"');
    }
}
