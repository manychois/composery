<?php

declare(strict_types=1);

namespace Manychois\Composery;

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
use Manychois\Composery\Contract\ComposerInterface as IComposer;
use Manychois\Composery\Contract\OptionsInterface as IOption;
use Manychois\Composery\Environment\ComposerEnvironment;
use Manychois\Composery\Runner\BinaryLocator;
use Manychois\Composery\Runner\ComposerResult;
use Manychois\Composery\Runner\ComposerRunner;
use Manychois\Composery\Runner\OutputLine;
use Override;

/**
 * Main entry point for running Composer commands.
 *
 * Delegates all command execution to a ComposerRunner, providing both blocking
 * and streaming variants for every supported Composer command.
 */
final class Composer implements IComposer
{
    private readonly ComposerRunner $runner;

    /**
     * Creates a new Composer instance.
     *
     * @param ComposerEnvironment $environment The environment configuration.
     * @param ?BinaryLocator $locator The binary locator, or null to use the default.
     */
    public function __construct(
        ComposerEnvironment $environment,
        ?BinaryLocator $locator = null,
    ) {
        $this->runner = new ComposerRunner($environment, $locator);
    }

    /**
     * Drains the runner stream and returns the ComposerResult.
     *
     * @param list<string> $packages
     */
    private function getRunnerResult(string $command, array $packages, IOption $options): ComposerResult
    {
        $gen = $this->runner->stream($command, $packages, $options);
        while ($gen->valid()) {
            $gen->next();
        }

        return $gen->getReturn();
    }

    #region implements IComposer

    /**
     * {@inheritDoc}
     */
    #[Override]
    public function init(InitOptions $options = new InitOptions()): ComposerResult
    {
        return $this->getRunnerResult('init', [], $options);
    }

    /**
     * {@inheritDoc}
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    #[Override]
    public function initStreaming(InitOptions $options = new InitOptions()): Generator
    {
        return $this->runner->stream('init', [], $options);
    }

    /**
     * {@inheritDoc}
     */
    #[Override]
    public function checkPlatformReqs(
        CheckPlatformReqsOptions $options = new CheckPlatformReqsOptions(),
    ): ComposerResult {
        return $this->getRunnerResult('check-platform-reqs', [], $options);
    }

    /**
     * {@inheritDoc}
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    #[Override]
    public function checkPlatformReqsStreaming(
        CheckPlatformReqsOptions $options = new CheckPlatformReqsOptions(),
    ): Generator {
        return $this->runner->stream('check-platform-reqs', [], $options);
    }

    /**
     * {@inheritDoc}
     */
    #[Override]
    public function dumpAutoload(
        DumpAutoloadOptions $options = new DumpAutoloadOptions(),
    ): ComposerResult {
        return $this->getRunnerResult('dump-autoload', [], $options);
    }

    /**
     * {@inheritDoc}
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    #[Override]
    public function dumpAutoloadStreaming(
        DumpAutoloadOptions $options = new DumpAutoloadOptions(),
    ): Generator {
        return $this->runner->stream('dump-autoload', [], $options);
    }

    /**
     * {@inheritDoc}
     */
    #[Override]
    public function install(InstallOptions $options = new InstallOptions()): ComposerResult
    {
        return $this->getRunnerResult('install', [], $options);
    }

    /**
     * {@inheritDoc}
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    #[Override]
    public function installStreaming(InstallOptions $options = new InstallOptions()): Generator
    {
        return $this->runner->stream('install', [], $options);
    }

    /**
     * {@inheritDoc}
     */
    #[Override]
    public function outdated(OutdatedOptions $options = new OutdatedOptions()): ComposerResult
    {
        return $this->getRunnerResult('outdated', [], $options);
    }

    /**
     * {@inheritDoc}
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    #[Override]
    public function outdatedStreaming(OutdatedOptions $options = new OutdatedOptions()): Generator
    {
        return $this->runner->stream('outdated', [], $options);
    }

    /**
     * {@inheritDoc}
     *
     * @param non-empty-list<non-empty-string> $packages
     */
    #[Override]
    public function remove(array $packages, RemoveOptions $options = new RemoveOptions()): ComposerResult
    {
        return $this->getRunnerResult('remove', $packages, $options);
    }

    /**
     * {@inheritDoc}
     *
     * @param non-empty-list<non-empty-string> $packages
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    #[Override]
    public function removeStreaming(array $packages, RemoveOptions $options = new RemoveOptions()): Generator
    {
        return $this->runner->stream('remove', $packages, $options);
    }

    /**
     * {@inheritDoc}
     *
     * @param non-empty-list<non-empty-string> $packages
     */
    #[Override]
    public function require(array $packages, RequireOptions $options = new RequireOptions()): ComposerResult
    {
        return $this->getRunnerResult('require', $packages, $options);
    }

    /**
     * {@inheritDoc}
     *
     * @param non-empty-list<non-empty-string> $packages
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    #[Override]
    public function requireStreaming(array $packages, RequireOptions $options = new RequireOptions()): Generator
    {
        return $this->runner->stream('require', $packages, $options);
    }

    /**
     * {@inheritDoc}
     */
    #[Override]
    public function show(ShowOptions $options = new ShowOptions()): ComposerResult
    {
        return $this->getRunnerResult('show', [], $options);
    }

    /**
     * {@inheritDoc}
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    #[Override]
    public function showStreaming(ShowOptions $options = new ShowOptions()): Generator
    {
        return $this->runner->stream('show', [], $options);
    }

    /**
     * {@inheritDoc}
     *
     * @param list<non-empty-string> $packages
     */
    #[Override]
    public function update(array $packages = [], UpdateOptions $options = new UpdateOptions()): ComposerResult
    {
        return $this->getRunnerResult('update', $packages, $options);
    }

    /**
     * {@inheritDoc}
     *
     * @param list<non-empty-string> $packages
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    #[Override]
    public function updateStreaming(array $packages = [], UpdateOptions $options = new UpdateOptions()): Generator
    {
        return $this->runner->stream('update', $packages, $options);
    }

    /**
     * {@inheritDoc}
     */
    #[Override]
    public function validate(ValidateOptions $options = new ValidateOptions()): ComposerResult
    {
        return $this->getRunnerResult('validate', [], $options);
    }

    /**
     * {@inheritDoc}
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    #[Override]
    public function validateStreaming(ValidateOptions $options = new ValidateOptions()): Generator
    {
        return $this->runner->stream('validate', [], $options);
    }

    #endregion implements IComposer
}
