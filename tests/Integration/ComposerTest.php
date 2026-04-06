<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Integration;

use Generator;
use Manychois\Composery\Command\Options\CheckPlatformReqsOptions;
use Manychois\Composery\Command\Options\DumpAutoloadOptions;
use Manychois\Composery\Command\Options\InitOptions;
use Manychois\Composery\Command\Options\InstallOptions;
use Manychois\Composery\Command\Options\OutdatedOptions;
use Manychois\Composery\Command\Options\RemoveOptions;
use Manychois\Composery\Command\Options\RequireOptions;
use Manychois\Composery\Command\Options\ShowOptions;
use Manychois\Composery\Command\Options\UpdateOptions;
use Manychois\Composery\Command\Options\ValidateOptions;
use Manychois\Composery\Composer;
use Manychois\Composery\Environment\ComposerEnvironment;
use Manychois\Composery\Runner\ComposerResult;
use Manychois\Composery\Runner\OutputLine;
use Manychois\Composery\Runner\OutputSource;
use Manychois\Composery\Schema\Enum\MinimumStability;
use PHPUnit\Framework\TestCase;

final class ComposerTest extends TestCase
{
    private static string $binaryPath;
    private static string $sampleProjectDir;

    public static function setUpBeforeClass(): void
    {
        self::$binaryPath = __DIR__ . '/composer';
        if (!\is_file(self::$binaryPath)) {
            self::markTestSkipped('Integration test composer binary not found at ' . self::$binaryPath);
        }

        self::$sampleProjectDir = __DIR__ . '/sample-project';
    }

    private static function makeComposer(): Composer
    {
        $env = new ComposerEnvironment(
            workingDir: self::$sampleProjectDir,
            binaryPath: self::$binaryPath,
        );

        return new Composer($env);
    }

    private static function clearDirectory(string $dir): void
    {
        $entries = \scandir($dir);
        if ($entries === false) {
            return;
        }

        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }

            $path = $dir . \DIRECTORY_SEPARATOR . $entry;
            if (\is_dir($path)) {
                self::clearDirectory($path);
                \rmdir($path);
            } else {
                \unlink($path);
            }
        }
    }

    /**
     * Drains a Composer streaming generator, asserting every yielded value is a well-formed OutputLine.
     *
     * @param Generator<int, OutputLine, null, ComposerResult> $gen
     *
     * @return array{list<OutputLine>, ComposerResult}
     */
    private static function drainStream(Generator $gen): array
    {
        $lines = [];

        foreach ($gen as $index => $line) {
            self::assertIsInt($index);
            self::assertInstanceOf(OutputLine::class, $line);
            self::assertInstanceOf(OutputSource::class, $line->source);
            self::assertIsFloat($line->timestamp);
            self::assertIsString($line->content);
            $lines[] = $line;
        }

        return [$lines, $gen->getReturn()];
    }

    /**
     * Prepares a blank sample-project directory for the test series.
     */
    public function testSetUpSampleProject(): void
    {
        if (\is_dir(self::$sampleProjectDir)) {
            self::clearDirectory(self::$sampleProjectDir);
        } else {
            \mkdir(self::$sampleProjectDir, 0755, true);
        }

        self::assertDirectoryExists(self::$sampleProjectDir);

        $entries = \scandir(self::$sampleProjectDir);
        $remaining = \array_values(\array_diff($entries !== false ? $entries : [], ['.', '..']));
        self::assertSame([], $remaining, 'sample-project directory should be empty after setup');
    }

    /**
     * Verifies that `initStreaming` creates a composer.json and yields output lines.
     *
     * @depends testSetUpSampleProject
     */
    public function testInitStreaming(): void
    {
        $options = new InitOptions();
        $options->name = 'vendor/sample-project';
        $options->description = 'A sample project for integration testing.';
        $options->license = 'MIT';
        $options->stability = MinimumStability::Dev;
        $options->noScripts = true;
        $options->noPlugins = true;

        [$lines, $result] = self::drainStream(self::makeComposer()->initStreaming($options));

        self::assertTrue(
            $result->successful(),
            'composer init failed (exit ' . $result->exitCode() . "): \n" . $result->output(),
        );
        self::assertSame(0, $result->exitCode());
        self::assertGreaterThan(0.0, $result->duration());
        self::assertNotEmpty($lines, 'Expected at least one output line from composer init');
        self::assertFileExists(
            self::$sampleProjectDir . '/composer.json',
            'composer init should have created composer.json',
        );
    }

    /**
     * Verifies that `requireStreaming` adds a package and yields output lines.
     *
     * @depends testInitStreaming
     */
    public function testRequireStreaming(): void
    {
        $options = new RequireOptions();
        $options->noScripts = true;
        $options->noPlugins = true;

        [$lines, $result] = self::drainStream(
            self::makeComposer()->requireStreaming(['manychois/php-strong'], $options),
        );

        self::assertTrue(
            $result->successful(),
            'composer require failed (exit ' . $result->exitCode() . "): \n" . $result->output(),
        );
        self::assertSame(0, $result->exitCode());
        self::assertGreaterThan(0.0, $result->duration());
        self::assertNotEmpty($lines, 'Expected at least one output line from composer require');

        $composerJson = \json_decode(
            \file_get_contents(self::$sampleProjectDir . '/composer.json') ?: '{}',
            true,
        );
        self::assertIsArray($composerJson);
        self::assertArrayHasKey('require', $composerJson);
        self::assertArrayHasKey('manychois/php-strong', $composerJson['require']);

        self::assertDirectoryExists(
            self::$sampleProjectDir . '/vendor/manychois/php-strong',
            'Package source files should be installed under vendor/',
        );
    }

    /**
     * Verifies that `validateStreaming` confirms the project manifest is valid.
     *
     * @depends testRequireStreaming
     */
    public function testValidateStreaming(): void
    {
        $options = new ValidateOptions();
        $options->noScripts = true;

        [$lines, $result] = self::drainStream(self::makeComposer()->validateStreaming($options));

        self::assertTrue(
            $result->successful(),
            'composer validate failed (exit ' . $result->exitCode() . "): \n" . $result->output(),
        );
        self::assertSame(0, $result->exitCode());
        self::assertGreaterThan(0.0, $result->duration());
    }

    /**
     * Verifies that `showStreaming` lists installed packages including the one we required.
     *
     * @depends testValidateStreaming
     */
    public function testShowStreaming(): void
    {
        $options = new ShowOptions();
        $options->noScripts = true;

        [$lines, $result] = self::drainStream(self::makeComposer()->showStreaming($options));

        self::assertTrue(
            $result->successful(),
            'composer show failed (exit ' . $result->exitCode() . "): \n" . $result->output(),
        );
        self::assertSame(0, $result->exitCode());
        self::assertGreaterThan(0.0, $result->duration());
        self::assertNotEmpty($lines, 'Expected at least one output line from composer show');

        $mentionsPackage = false;
        foreach ($lines as $line) {
            if (\str_contains($line->content, 'manychois/php-strong')) {
                $mentionsPackage = true;
                break;
            }
        }
        self::assertTrue($mentionsPackage, 'composer show output should mention manychois/php-strong');
    }

    /**
     * Verifies that `outdatedStreaming` runs successfully.
     *
     * Exit code 0 means all packages are up to date; 1 means some are outdated — both are normal.
     *
     * @depends testShowStreaming
     */
    public function testOutdatedStreaming(): void
    {
        $options = new OutdatedOptions();
        $options->noScripts = true;
        $options->noPlugins = true;

        [, $result] = self::drainStream(self::makeComposer()->outdatedStreaming($options));

        self::assertContains(
            $result->exitCode(),
            [0, 1],
            'composer outdated should exit with 0 (up to date) or 1 (outdated packages found), got '
                . $result->exitCode(),
        );
        self::assertGreaterThan(0.0, $result->duration());
    }

    /**
     * Verifies that `checkPlatformReqsStreaming` confirms all platform requirements are satisfied.
     *
     * @depends testOutdatedStreaming
     */
    public function testCheckPlatformReqsStreaming(): void
    {
        $options = new CheckPlatformReqsOptions();
        $options->noScripts = true;
        $options->noPlugins = true;

        [$lines, $result] = self::drainStream(self::makeComposer()->checkPlatformReqsStreaming($options));

        self::assertTrue(
            $result->successful(),
            'composer check-platform-reqs failed (exit ' . $result->exitCode() . "): \n" . $result->output(),
        );
        self::assertSame(0, $result->exitCode());
        self::assertGreaterThan(0.0, $result->duration());
        self::assertNotEmpty($lines, 'Expected at least one output line from composer check-platform-reqs');
    }

    /**
     * Verifies that `dumpAutoloadStreaming` regenerates the autoloader.
     *
     * @depends testCheckPlatformReqsStreaming
     */
    public function testDumpAutoloadStreaming(): void
    {
        $options = new DumpAutoloadOptions();
        $options->noScripts = true;
        $options->noPlugins = true;

        [$lines, $result] = self::drainStream(self::makeComposer()->dumpAutoloadStreaming($options));

        self::assertTrue(
            $result->successful(),
            'composer dump-autoload failed (exit ' . $result->exitCode() . "): \n" . $result->output(),
        );
        self::assertSame(0, $result->exitCode());
        self::assertGreaterThan(0.0, $result->duration());
        self::assertNotEmpty($lines, 'Expected at least one output line from composer dump-autoload');
        self::assertFileExists(
            self::$sampleProjectDir . '/vendor/autoload.php',
            'dump-autoload should regenerate vendor/autoload.php',
        );
    }

    /**
     * Verifies that `updateStreaming` updates the required package.
     *
     * @depends testDumpAutoloadStreaming
     */
    public function testUpdateStreaming(): void
    {
        $options = new UpdateOptions();
        $options->noScripts = true;
        $options->noPlugins = true;

        [$lines, $result] = self::drainStream(
            self::makeComposer()->updateStreaming(['manychois/php-strong'], $options),
        );

        self::assertTrue(
            $result->successful(),
            'composer update failed (exit ' . $result->exitCode() . "): \n" . $result->output(),
        );
        self::assertSame(0, $result->exitCode());
        self::assertGreaterThan(0.0, $result->duration());
        self::assertNotEmpty($lines, 'Expected at least one output line from composer update');
    }

    /**
     * Verifies that `installStreaming` reinstalls packages from the lock file after vendor is removed.
     *
     * @depends testUpdateStreaming
     */
    public function testInstallStreaming(): void
    {
        $vendorDir = self::$sampleProjectDir . '/vendor';
        self::clearDirectory($vendorDir);
        \rmdir($vendorDir);
        self::assertDirectoryDoesNotExist($vendorDir, 'vendor/ should be removed before running install');

        $options = new InstallOptions();
        $options->noScripts = true;
        $options->noPlugins = true;

        [$lines, $result] = self::drainStream(self::makeComposer()->installStreaming($options));

        self::assertTrue(
            $result->successful(),
            'composer install failed (exit ' . $result->exitCode() . "): \n" . $result->output(),
        );
        self::assertSame(0, $result->exitCode());
        self::assertGreaterThan(0.0, $result->duration());
        self::assertNotEmpty($lines, 'Expected at least one output line from composer install');
        self::assertDirectoryExists(
            self::$sampleProjectDir . '/vendor/manychois/php-strong',
            'composer install should restore vendor/manychois/php-strong',
        );
        self::assertFileExists(
            self::$sampleProjectDir . '/vendor/autoload.php',
            'composer install should recreate vendor/autoload.php',
        );
    }

    /**
     * Verifies that `removeStreaming` removes a package from the project.
     *
     * @depends testInstallStreaming
     */
    public function testRemoveStreaming(): void
    {
        $options = new RemoveOptions();
        $options->noScripts = true;
        $options->noPlugins = true;

        [$lines, $result] = self::drainStream(
            self::makeComposer()->removeStreaming(['manychois/php-strong'], $options),
        );

        self::assertTrue(
            $result->successful(),
            'composer remove failed (exit ' . $result->exitCode() . "): \n" . $result->output(),
        );
        self::assertSame(0, $result->exitCode());
        self::assertGreaterThan(0.0, $result->duration());
        self::assertNotEmpty($lines, 'Expected at least one output line from composer remove');

        $composerJson = \json_decode(
            \file_get_contents(self::$sampleProjectDir . '/composer.json') ?: '{}',
            true,
        );
        self::assertIsArray($composerJson);
        $require = $composerJson['require'] ?? [];
        self::assertArrayNotHasKey(
            'manychois/php-strong',
            $require,
            'manychois/php-strong should be removed from require in composer.json',
        );

        self::assertDirectoryDoesNotExist(
            self::$sampleProjectDir . '/vendor/manychois/php-strong',
            'vendor/manychois/php-strong should be deleted after remove',
        );
    }

    // -------------------------------------------------------------------------
    // Blocking variants — second pass through the same command sequence
    // -------------------------------------------------------------------------

    /**
     * Verifies that the blocking `validate()` returns a ComposerResult directly.
     *
     * @depends testRemoveStreaming
     */
    public function testValidate(): void
    {
        $options = new ValidateOptions();
        $options->noScripts = true;

        $result = self::makeComposer()->validate($options);

        self::assertInstanceOf(ComposerResult::class, $result);
        self::assertTrue(
            $result->successful(),
            'composer validate failed (exit ' . $result->exitCode() . "): \n" . $result->output(),
        );
        self::assertSame(0, $result->exitCode());
        self::assertGreaterThan(0.0, $result->duration());
    }

    /**
     * Verifies that the blocking `show()` returns a ComposerResult with output.
     *
     * @depends testValidate
     */
    public function testShow(): void
    {
        $options = new ShowOptions();
        $options->noScripts = true;

        $result = self::makeComposer()->show($options);

        self::assertInstanceOf(ComposerResult::class, $result);
        self::assertTrue(
            $result->successful(),
            'composer show failed (exit ' . $result->exitCode() . "): \n" . $result->output(),
        );
        self::assertSame(0, $result->exitCode());
        self::assertGreaterThan(0.0, $result->duration());
    }

    /**
     * Verifies that the blocking `require()` adds a package.
     *
     * @depends testShow
     */
    public function testRequire(): void
    {
        $options = new RequireOptions();
        $options->noScripts = true;
        $options->noPlugins = true;

        $result = self::makeComposer()->require(['manychois/php-strong'], $options);

        self::assertInstanceOf(ComposerResult::class, $result);
        self::assertTrue(
            $result->successful(),
            'composer require failed (exit ' . $result->exitCode() . "): \n" . $result->output(),
        );
        self::assertSame(0, $result->exitCode());
        self::assertGreaterThan(0.0, $result->duration());

        $composerJson = \json_decode(
            \file_get_contents(self::$sampleProjectDir . '/composer.json') ?: '{}',
            true,
        );
        self::assertIsArray($composerJson);
        self::assertArrayHasKey('manychois/php-strong', $composerJson['require'] ?? []);
        self::assertDirectoryExists(self::$sampleProjectDir . '/vendor/manychois/php-strong');
    }

    /**
     * Verifies that the blocking `outdated()` exits with a normal status code.
     *
     * @depends testRequire
     */
    public function testOutdated(): void
    {
        $options = new OutdatedOptions();
        $options->noScripts = true;
        $options->noPlugins = true;

        $result = self::makeComposer()->outdated($options);

        self::assertInstanceOf(ComposerResult::class, $result);
        self::assertContains(
            $result->exitCode(),
            [0, 1],
            'composer outdated should exit 0 (up to date) or 1 (outdated found), got ' . $result->exitCode(),
        );
        self::assertGreaterThan(0.0, $result->duration());
    }

    /**
     * Verifies that the blocking `checkPlatformReqs()` confirms platform requirements are met.
     *
     * @depends testOutdated
     */
    public function testCheckPlatformReqs(): void
    {
        $options = new CheckPlatformReqsOptions();
        $options->noScripts = true;
        $options->noPlugins = true;

        $result = self::makeComposer()->checkPlatformReqs($options);

        self::assertInstanceOf(ComposerResult::class, $result);
        self::assertTrue(
            $result->successful(),
            'composer check-platform-reqs failed (exit ' . $result->exitCode() . "): \n" . $result->output(),
        );
        self::assertSame(0, $result->exitCode());
        self::assertGreaterThan(0.0, $result->duration());
    }

    /**
     * Verifies that the blocking `update()` updates the required package.
     *
     * @depends testCheckPlatformReqs
     */
    public function testUpdate(): void
    {
        $options = new UpdateOptions();
        $options->noScripts = true;
        $options->noPlugins = true;

        $result = self::makeComposer()->update(['manychois/php-strong'], $options);

        self::assertInstanceOf(ComposerResult::class, $result);
        self::assertTrue(
            $result->successful(),
            'composer update failed (exit ' . $result->exitCode() . "): \n" . $result->output(),
        );
        self::assertSame(0, $result->exitCode());
        self::assertGreaterThan(0.0, $result->duration());
    }

    /**
     * Verifies that the blocking `dumpAutoload()` regenerates the autoloader.
     *
     * @depends testUpdate
     */
    public function testDumpAutoload(): void
    {
        $options = new DumpAutoloadOptions();
        $options->noScripts = true;
        $options->noPlugins = true;

        $result = self::makeComposer()->dumpAutoload($options);

        self::assertInstanceOf(ComposerResult::class, $result);
        self::assertTrue(
            $result->successful(),
            'composer dump-autoload failed (exit ' . $result->exitCode() . "): \n" . $result->output(),
        );
        self::assertSame(0, $result->exitCode());
        self::assertGreaterThan(0.0, $result->duration());
        self::assertFileExists(self::$sampleProjectDir . '/vendor/autoload.php');
    }

    /**
     * Verifies that the blocking `install()` reinstalls packages from the lock file.
     *
     * @depends testDumpAutoload
     */
    public function testInstall(): void
    {
        $vendorDir = self::$sampleProjectDir . '/vendor';
        self::clearDirectory($vendorDir);
        \rmdir($vendorDir);
        self::assertDirectoryDoesNotExist($vendorDir, 'vendor/ should be removed before running install');

        $options = new InstallOptions();
        $options->noScripts = true;
        $options->noPlugins = true;

        $result = self::makeComposer()->install($options);

        self::assertInstanceOf(ComposerResult::class, $result);
        self::assertTrue(
            $result->successful(),
            'composer install failed (exit ' . $result->exitCode() . "): \n" . $result->output(),
        );
        self::assertSame(0, $result->exitCode());
        self::assertGreaterThan(0.0, $result->duration());
        self::assertDirectoryExists(self::$sampleProjectDir . '/vendor/manychois/php-strong');
        self::assertFileExists(self::$sampleProjectDir . '/vendor/autoload.php');
    }

    /**
     * Verifies that the blocking `remove()` removes a package from the project.
     *
     * @depends testInstall
     */
    public function testRemove(): void
    {
        $options = new RemoveOptions();
        $options->noScripts = true;
        $options->noPlugins = true;

        $result = self::makeComposer()->remove(['manychois/php-strong'], $options);

        self::assertInstanceOf(ComposerResult::class, $result);
        self::assertTrue(
            $result->successful(),
            'composer remove failed (exit ' . $result->exitCode() . "): \n" . $result->output(),
        );
        self::assertSame(0, $result->exitCode());
        self::assertGreaterThan(0.0, $result->duration());

        $composerJson = \json_decode(
            \file_get_contents(self::$sampleProjectDir . '/composer.json') ?: '{}',
            true,
        );
        self::assertIsArray($composerJson);
        self::assertArrayNotHasKey('manychois/php-strong', $composerJson['require'] ?? []);
        self::assertDirectoryDoesNotExist(self::$sampleProjectDir . '/vendor/manychois/php-strong');
    }
}
