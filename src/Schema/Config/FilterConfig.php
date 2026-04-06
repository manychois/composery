<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Config;

/**
 * Represents filter configuration for Composer.
 */
final class FilterConfig
{
    /** Whether to ignore unreachable repositories. */
    public ?bool $ignoreUnreachable = null;

    /** @var list<string> Packages that should not be filtered. */
    public array $unfilteredPackages = [];

    /** @var array<string, mixed> Source filter configuration. */
    public array $sources = [];
}
