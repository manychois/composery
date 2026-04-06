<?php

declare(strict_types=1);

namespace Manychois\Composery\Command\Options;

use Manychois\Composery\Command\Enum\ListFormat;
use Override;

/**
 * Options for the `composer outdated` command.
 */
final class OutdatedOptions extends AbstractGlobalOption
{
    public bool $direct = false;
    public bool $strict = false;
    public bool $minorOnly = false;
    public ListFormat $format = ListFormat::Text;

    #region extends AbstractGlobalOption

    /**
     * @inheritDoc
     */
    #[Override]
    public function toArgs(): array
    {
        $args = [];

        if ($this->direct) {
            $args[] = '--direct';
        }
        if ($this->strict) {
            $args[] = '--strict';
        }
        if ($this->minorOnly) {
            $args[] = '--minor-only';
        }
        if ($this->format !== ListFormat::Text) {
            $args[] = '--format=' . $this->format->value;
        }

        return [...$args, ...parent::toArgs()];
    }

    #endregion extends AbstractGlobalOption
}
