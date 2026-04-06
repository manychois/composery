<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

/**
 * Represents a package author.
 */
final class Author
{
    /** Full name of the author. */
    public string $name = '';

    /** Email address of the author. */
    public ?string $email = null;

    /** Homepage URL for the author. */
    public ?string $homepage = null;

    /** Author's role in the project. */
    public ?string $role = null;
}
