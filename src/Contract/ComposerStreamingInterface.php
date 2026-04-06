<?php

declare(strict_types=1);

namespace Manychois\Composery\Contract;

use Generator;
use Manychois\Composery\Command\Options\CheckPlatformReqsOptions;
use Manychois\Composery\Command\Options\DumpAutoloadOptions;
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
 * Streaming interface for Composer operations.
 *
 * Each method returns a Generator that yields OutputLine instances as the
 * Composer process produces output, with ComposerResult as the return value.
 */
interface ComposerStreamingInterface
{
    /**
     * Runs `composer install` with streaming output.
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function installStreaming(InstallOptions $options = new InstallOptions()): Generator;

    /**
     * Runs `composer update` with streaming output.
     *
     * @param list<non-empty-string> $packages
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function updateStreaming(array $packages = [], UpdateOptions $options = new UpdateOptions()): Generator;

    /**
     * Runs `composer require` with streaming output.
     *
     * @param non-empty-list<non-empty-string> $packages
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function requireStreaming(array $packages, RequireOptions $options = new RequireOptions()): Generator;

    /**
     * Runs `composer remove` with streaming output.
     *
     * @param non-empty-list<non-empty-string> $packages
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function removeStreaming(array $packages, RemoveOptions $options = new RemoveOptions()): Generator;

    /**
     * Runs `composer dump-autoload` with streaming output.
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function dumpAutoloadStreaming(
        DumpAutoloadOptions $options = new DumpAutoloadOptions(),
    ): Generator;

    /**
     * Runs `composer validate` with streaming output.
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function validateStreaming(ValidateOptions $options = new ValidateOptions()): Generator;

    /**
     * Runs `composer show` with streaming output.
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function showStreaming(ShowOptions $options = new ShowOptions()): Generator;

    /**
     * Runs `composer outdated` with streaming output.
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function outdatedStreaming(OutdatedOptions $options = new OutdatedOptions()): Generator;

    /**
     * Runs `composer check-platform-reqs` with streaming output.
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function checkPlatformReqsStreaming(
        CheckPlatformReqsOptions $options = new CheckPlatformReqsOptions(),
    ): Generator;
}
