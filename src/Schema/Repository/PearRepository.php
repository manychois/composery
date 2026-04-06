<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Repository;

/**
 * Represents a PEAR-type repository.
 */
final class PearRepository
{
    /** The PEAR channel URL. */
    public string $url = '';

    /** Optional name for the repository. */
    public ?string $name = null;

    /** Whether this repository is canonical. */
    public ?bool $canonical = null;

    /** @var list<string> Package name patterns this repository is limited to. */
    public array $only = [];

    /** @var list<string> Package name patterns to exclude from this repository. */
    public array $exclude = [];

    /** Vendor alias for PEAR packages. */
    public ?string $vendorAlias = null;
}
