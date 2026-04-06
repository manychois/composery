<?php

declare(strict_types=1);

namespace Manychois\Composery\Command\Options;

use Manychois\Composery\Contract\OptionsInterface as IOption;
use Override;

/**
 * Options for the `composer install` command.
 */
final readonly class InstallOptions implements IOption
{
    #region implements IOption

    /**
     * @inheritDoc
     */
    #[Override]
    public function toArgs(): array
    {
        return [];
    }

    #endregion implements IOption
}
