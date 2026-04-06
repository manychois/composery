<?php

declare(strict_types=1);

namespace Manychois\Composery\Command\Options;

use Manychois\Composery\Command\Enum\ListFormat;
use Override;

/**
 * Options for the `composer show` command.
 */
final class ShowOptions extends AbstractGlobalOption
{
    public bool $installedOnly = false;
    public bool $selfExclude = false;
    public ListFormat $format = ListFormat::Text;

    #region extends AbstractGlobalOption

    /**
     * @inheritDoc
     */
    #[Override]
    public function toArgs(): array
    {
        $args = [];

        if ($this->installedOnly) {
            $args[] = '--installed';
        }
        if ($this->selfExclude) {
            $args[] = '--no-self';
        }
        if ($this->format !== ListFormat::Text) {
            $args[] = '--format=' . $this->format->value;
        }

        return [...$args, ...parent::toArgs()];
    }

    #endregion extends AbstractGlobalOption
}
