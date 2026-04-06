<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

/**
 * Represents a configure option for a PHP extension build.
 */
final class ConfigureOption
{
    /** The option name. */
    public string $name = '';

    /** Whether the option requires a value. */
    public bool $needsValue = false;

    /** Description of the option. */
    public ?string $description = null;
}
