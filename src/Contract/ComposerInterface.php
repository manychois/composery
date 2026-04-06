<?php

declare(strict_types=1);

namespace Manychois\Composery\Contract;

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

/**
 * Blocking interface for Composer operations.
 *
 * Every method runs a Composer command and returns a ComposerResult
 * after the process completes.
 */
interface ComposerInterface
{
    /**
     * Runs `composer install`.
     */
    public function install(InstallOptions $options = new InstallOptions()): ComposerResult;

    /**
     * Runs `composer update`.
     *
     * @param list<non-empty-string> $packages
     */
    public function update(array $packages = [], UpdateOptions $options = new UpdateOptions()): ComposerResult;

    /**
     * Runs `composer require`.
     *
     * @param non-empty-list<non-empty-string> $packages
     */
    public function require(array $packages, RequireOptions $options = new RequireOptions()): ComposerResult;

    /**
     * Runs `composer remove`.
     *
     * @param non-empty-list<non-empty-string> $packages
     */
    public function remove(array $packages, RemoveOptions $options = new RemoveOptions()): ComposerResult;

    /**
     * Runs `composer dump-autoload`.
     */
    public function dumpAutoload(
        DumpAutoloadOptions $options = new DumpAutoloadOptions(),
    ): ComposerResult;

    /**
     * Runs `composer validate`.
     */
    public function validate(ValidateOptions $options = new ValidateOptions()): ComposerResult;

    /**
     * Runs `composer show`.
     */
    public function show(ShowOptions $options = new ShowOptions()): ComposerResult;

    /**
     * Runs `composer outdated`.
     */
    public function outdated(OutdatedOptions $options = new OutdatedOptions()): ComposerResult;

    /**
     * Runs `composer check-platform-reqs`.
     */
    public function checkPlatformReqs(
        CheckPlatformReqsOptions $options = new CheckPlatformReqsOptions(),
    ): ComposerResult;
}
