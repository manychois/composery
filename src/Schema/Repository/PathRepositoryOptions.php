<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Repository;

/**
 * Represents options for a path-type repository.
 */
final class PathRepositoryOptions
{
    /** Reference handling mode (none, config, or auto). */
    public ?string $reference = null;

    /** Whether to create a symlink instead of copying. */
    public ?bool $symlink = null;

    /** Whether to use relative symlinks. */
    public ?bool $relative = null;

    /** @var array<string, string> Version overrides for packages in this repository. */
    public array $versions = [];
}
