<?php

declare(strict_types=1);

namespace Manychois\Composery\Contract;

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
use Manychois\Composery\Runner\ComposerResult;
use Manychois\Composery\Runner\OutputLine;

/**
 * Interface for Composer operations.
 *
 * Provides blocking methods that return a ComposerResult after the process
 * completes, and streaming variants that yield OutputLine instances as the
 * Composer process produces output.
 */
interface ComposerInterface
{
    /**
     * Runs `composer init`.
     */
    public function init(InitOptions $options = new InitOptions()): ComposerResult;

    /**
     * Runs `composer init` with streaming output.
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function initStreaming(InitOptions $options = new InitOptions()): Generator;

    /**
     * Runs `composer check-platform-reqs`.
     */
    public function checkPlatformReqs(
        CheckPlatformReqsOptions $options = new CheckPlatformReqsOptions(),
    ): ComposerResult;

    /**
     * Runs `composer check-platform-reqs` with streaming output.
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function checkPlatformReqsStreaming(
        CheckPlatformReqsOptions $options = new CheckPlatformReqsOptions(),
    ): Generator;

    /**
     * Runs `composer dump-autoload`.
     */
    public function dumpAutoload(
        DumpAutoloadOptions $options = new DumpAutoloadOptions(),
    ): ComposerResult;

    /**
     * Runs `composer dump-autoload` with streaming output.
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function dumpAutoloadStreaming(
        DumpAutoloadOptions $options = new DumpAutoloadOptions(),
    ): Generator;

    /**
     * Runs `composer install`.
     */
    public function install(InstallOptions $options = new InstallOptions()): ComposerResult;

    /**
     * Runs `composer install` with streaming output.
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function installStreaming(InstallOptions $options = new InstallOptions()): Generator;

    /**
     * Runs `composer outdated`.
     */
    public function outdated(OutdatedOptions $options = new OutdatedOptions()): ComposerResult;

    /**
     * Runs `composer outdated` with streaming output.
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function outdatedStreaming(OutdatedOptions $options = new OutdatedOptions()): Generator;

    /**
     * Runs `composer remove`.
     *
     * @param non-empty-list<non-empty-string> $packages
     */
    public function remove(array $packages, RemoveOptions $options = new RemoveOptions()): ComposerResult;

    /**
     * Runs `composer remove` with streaming output.
     *
     * @param non-empty-list<non-empty-string> $packages
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function removeStreaming(array $packages, RemoveOptions $options = new RemoveOptions()): Generator;

    /**
     * Runs `composer require`.
     *
     * @param non-empty-list<non-empty-string> $packages
     */
    public function require(array $packages, RequireOptions $options = new RequireOptions()): ComposerResult;

    /**
     * Runs `composer require` with streaming output.
     *
     * @param non-empty-list<non-empty-string> $packages
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function requireStreaming(array $packages, RequireOptions $options = new RequireOptions()): Generator;

    /**
     * Runs `composer show`.
     */
    public function show(ShowOptions $options = new ShowOptions()): ComposerResult;

    /**
     * Runs `composer show` with streaming output.
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function showStreaming(ShowOptions $options = new ShowOptions()): Generator;

    /**
     * Runs `composer update`.
     *
     * @param list<non-empty-string> $packages
     */
    public function update(array $packages = [], UpdateOptions $options = new UpdateOptions()): ComposerResult;

    /**
     * Runs `composer update` with streaming output.
     *
     * @param list<non-empty-string> $packages
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function updateStreaming(array $packages = [], UpdateOptions $options = new UpdateOptions()): Generator;

    /**
     * Runs `composer validate`.
     */
    public function validate(ValidateOptions $options = new ValidateOptions()): ComposerResult;

    /**
     * Runs `composer validate` with streaming output.
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function validateStreaming(ValidateOptions $options = new ValidateOptions()): Generator;
}
