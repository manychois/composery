<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Repository;

/**
 * Represents a package-type repository with inline package definitions.
 */
final class PackageRepository
{
    /** @var array<string, mixed>|list<array<string, mixed>> Inline package definition(s). */
    public array $package = [];

    /** Optional name for the repository. */
    public ?string $name = null;

    /** Whether this repository is canonical. */
    public ?bool $canonical = null;

    /** @var list<string> Package name patterns this repository is limited to. */
    public array $only = [];

    /** @var list<string> Package name patterns to exclude from this repository. */
    public array $exclude = [];
}
