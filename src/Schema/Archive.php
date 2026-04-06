<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

/**
 * Represents options for creating package archives for distribution.
 */
final class Archive
{
    /** A base name for the archive. */
    public ?string $name = null;

    /**
     * A list of patterns for paths to exclude or include if prefixed with an exclamation mark.
     *
     * @var list<string>
     */
    public array $exclude = [];
}
