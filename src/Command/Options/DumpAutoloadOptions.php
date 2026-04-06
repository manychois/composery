<?php

declare(strict_types=1);

namespace Manychois\Composery\Command\Options;

use Manychois\Composery\Contract\OptionsInterface as IOption;
use Override;

/**
 * Options for the `composer dump-autoload` command.
 */
final readonly class DumpAutoloadOptions implements IOption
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
