<?php

declare(strict_types=1);

namespace Manychois\Composery\Command\Options;

use Override;

/**
 * Options for the `composer dump-autoload` command.
 */
final class DumpAutoloadOptions extends AbstractGlobalOption
{
    public bool $noDev = false;
    public bool $optimize = false;
    public bool $classmapAuthoritative = false;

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
        if ($this->optimize) {
            $args[] = '--optimize';
        }
        if ($this->classmapAuthoritative) {
            $args[] = '--classmap-authoritative';
        }

        return [...$args, ...parent::toArgs()];
    }

    #endregion extends AbstractGlobalOption
}
