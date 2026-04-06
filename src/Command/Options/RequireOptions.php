<?php

declare(strict_types=1);

namespace Manychois\Composery\Command\Options;

use Manychois\Composery\Command\Enum\PreferMode;
use Override;

/**
 * Options for the `composer require` command.
 */
final class RequireOptions extends AbstractGlobalOption
{
    public bool $dev = false;
    public bool $noUpdate = false;
    public bool $updateWithDependencies = false;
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

        if ($this->dev) {
            $args[] = '--dev';
        }
        if ($this->noUpdate) {
            $args[] = '--no-update';
        }
        if ($this->updateWithDependencies) {
            $args[] = '--update-with-dependencies';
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
