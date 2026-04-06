<?php

declare(strict_types=1);

namespace Manychois\Composery\Command\Options;

use Override;

/**
 * Options for the `composer remove` command.
 */
final class RemoveOptions extends AbstractGlobalOption
{
    public bool $dev = false;
    public bool $noUpdate = false;
    public bool $ignorePlatformReqs = false;
    public bool $dryRun = false;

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
        if ($this->ignorePlatformReqs) {
            $args[] = '--ignore-platform-reqs';
        }
        if ($this->dryRun) {
            $args[] = '--dry-run';
        }

        return [...$args, ...parent::toArgs()];
    }

    #endregion extends AbstractGlobalOption
}
