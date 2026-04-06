<?php

declare(strict_types=1);

namespace Manychois\Composery\Command\Options;

use Manychois\Composery\Contract\OptionsInterface as IOption;
use Override;

/**
 * Abstract base class for Composer command options, providing global flags available to all commands.
 *
 * Global options handled elsewhere and therefore excluded:
 * - `--no-interaction` and `--no-ansi` are injected by the runner.
 * - `--ansi` conflicts with the runner's `--no-ansi` policy.
 */
abstract class AbstractGlobalOption implements IOption
{
    /** @var bool Displays help information. (`-h`) */
    public bool $help = false;

    /** @var bool Disables the use of the cache directory. */
    public bool $noCache = false;

    /** @var bool Disables plugins. */
    public bool $noPlugins = false;

    /** @var bool Skips execution of scripts defined in composer.json. */
    public bool $noScripts = false;

    /** @var bool Displays timing and memory usage information. */
    public bool $profile = false;

    /** @var bool Does not output any message. (`-q`) */
    public bool $quiet = false;

    /** @var bool Increases verbosity of messages. (`-v`) */
    public bool $verbose = false;

    /** @var bool Displays the application version. (`-V`) */
    public bool $version = false;

    /** @var ?string If specified, uses the given directory as working directory. (`-d`) */
    public ?string $workingDir = null;

    #region implements IOption

    /**
     * @inheritDoc
     */
    #[Override]
    public function toArgs(): array
    {
        $args = [];

        if ($this->help) {
            $args[] = '--help';
        }
        if ($this->noCache) {
            $args[] = '--no-cache';
        }
        if ($this->noPlugins) {
            $args[] = '--no-plugins';
        }
        if ($this->noScripts) {
            $args[] = '--no-scripts';
        }
        if ($this->profile) {
            $args[] = '--profile';
        }
        if ($this->quiet) {
            $args[] = '--quiet';
        }
        if ($this->verbose) {
            $args[] = '--verbose';
        }
        if ($this->version) {
            $args[] = '--version';
        }
        if ($this->workingDir !== null) {
            $args[] = '--working-dir=' . '"' . \addcslashes($this->workingDir, '"\\') . '"';
        }

        return $args;
    }

    #endregion implements IOption
}
