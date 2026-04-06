<?php

declare(strict_types=1);

namespace Manychois\Composery\Command\Options;

use Manychois\Composery\Command\Enum\PreferMode;
use Override;

/**
 * Options for the `composer update` command.
 */
final class UpdateOptions extends AbstractGlobalOption
{
    public bool $noDev = false;
    public bool $lock = false;
    public bool $withDependencies = false;
    public bool $withAllDependencies = false;
    public bool $optimizeAutoloader = false;
    public bool $ignorePlatformReqs = false;
    public bool $dryRun = false;
    public PreferMode $prefer = PreferMode::None;

    #region extends AbstractGlobalOption

    /**
     * @inheritDoc
     */
    #[Override]
    public function toArgs(): array
    {
        $args = [];

        if ($this->noDev) {
            $args[] = '--no-dev';
        }
        if ($this->lock) {
            $args[] = '--lock';
        }
        if ($this->withDependencies) {
            $args[] = '--with-dependencies';
        }
        if ($this->withAllDependencies) {
            $args[] = '--with-all-dependencies';
        }
        if ($this->optimizeAutoloader) {
            $args[] = '--optimize-autoloader';
        }
        if ($this->ignorePlatformReqs) {
            $args[] = '--ignore-platform-reqs';
        }
        if ($this->dryRun) {
            $args[] = '--dry-run';
        }
        if ($this->prefer !== PreferMode::None) {
            $args[] = $this->prefer->value;
        }

        return [...$args, ...parent::toArgs()];
    }

    #endregion extends AbstractGlobalOption
}
