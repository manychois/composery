<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Repository;

/**
 * Represents a Composer-type repository.
 */
final class ComposerRepository
{
    /** The repository URL. */
    public string $url = '';

    /** Optional name for the repository. */
    public ?string $name = null;

    /** Whether this repository is canonical. */
    public ?bool $canonical = null;

    /** @var list<string> Package name patterns this repository is limited to. */
    public array $only = [];

    /** @var list<string> Package name patterns to exclude from this repository. */
    public array $exclude = [];

    /** @var array<string, mixed> Additional options for the repository transport. */
    public array $options = [];

    /** Whether to allow SSL downgrade. */
    public ?bool $allowSslDowngrade = null;

    /** Whether to force lazy loading of provider data. */
    public ?bool $forceLazyProviders = null;

    /** @var array<string, mixed> Filter configuration for the repository. */
    public array $filter = [];
}
