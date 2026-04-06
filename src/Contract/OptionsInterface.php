<?php

declare(strict_types=1);

namespace Manychois\Composery\Contract;

/**
 * Common interface for all Composer command option objects.
 */
interface OptionsInterface
{
    /**
     * Converts the options into a list of CLI argument strings.
     *
     * @return list<string>
     */
    public function toArgs(): array;
}
