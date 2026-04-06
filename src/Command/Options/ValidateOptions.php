<?php

declare(strict_types=1);

namespace Manychois\Composery\Command\Options;

use Override;

/**
 * Options for the `composer validate` command.
 */
final class ValidateOptions extends AbstractGlobalOption
{
    public bool $noCheckAll = false;
    public bool $noCheckLock = false;
    public bool $strict = false;

    #region extends AbstractGlobalOption

    /**
     * @inheritDoc
     */
    #[Override]
    public function toArgs(): array
    {
        $args = [];

        if ($this->noCheckAll) {
            $args[] = '--no-check-all';
        }
        if ($this->noCheckLock) {
            $args[] = '--no-check-lock';
        }
        if ($this->strict) {
            $args[] = '--strict';
        }

        return [...$args, ...parent::toArgs()];
    }

    #endregion extends AbstractGlobalOption
}
