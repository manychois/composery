<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

/**
 * Represents a funding option for the package.
 */
final class Funding
{
    /** Type of funding or platform through which funding is possible. */
    public ?string $type = null;

    /** URL to a website with details on funding. */
    public ?string $url = null;
}
