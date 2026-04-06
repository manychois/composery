<?php

declare(strict_types=1);

namespace Manychois\Composery\Command\Options;

use Manychois\Composery\Command\Enum\PreferMode;
use Override;

/**
 * Options for the `composer install` command.
 */
final class InstallOptions extends AbstractGlobalOption
{
    public bool $noDev = false;
    public bool $noAutoloader = false;
    public bool $noProgress = false;
    public bool $optimizeAutoloader = false;
    public bool $classmapAuthoritative = false;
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
        if ($this->noAutoloader) {
            $args[] = '--no-autoloader';
        }
        if ($this->noProgress) {
            $args[] = '--no-progress';
        }
        if ($this->optimizeAutoloader) {
            $args[] = '--optimize-autoloader';
        }
        if ($this->classmapAuthoritative) {
            $args[] = '--classmap-authoritative';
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
