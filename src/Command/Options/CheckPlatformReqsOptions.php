<?php

declare(strict_types=1);

namespace Manychois\Composery\Command\Options;

use Override;

/**
 * Options for the `composer check-platform-reqs` command.
 */
final class CheckPlatformReqsOptions extends AbstractGlobalOption
{
    public bool $noDev = false;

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

        return [...$args, ...parent::toArgs()];
    }

    #endregion extends AbstractGlobalOption
}
