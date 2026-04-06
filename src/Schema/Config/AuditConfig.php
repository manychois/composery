<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Config;

use Manychois\Composery\Schema\Enum\AuditPolicy;

/**
 * Represents audit configuration for Composer.
 */
final class AuditConfig
{
    /** @var array<string, string>|list<string>|null Advisories to ignore. */
    public ?array $ignore = null;

    /** Policy for handling abandoned packages. */
    public ?AuditPolicy $abandoned = null;

    /** Policy for handling filtered advisories. */
    public ?AuditPolicy $filtered = null;

    /** @var array<string, string>|list<string>|null Severity levels to ignore. */
    public ?array $ignoreSeverity = null;

    /** Whether to ignore unreachable advisories. */
    public ?bool $ignoreUnreachable = null;

    /** Whether to block insecure packages. */
    public ?bool $blockInsecure = null;

    /** Whether to block abandoned packages. */
    public ?bool $blockAbandoned = null;

    /** @var array<string, string>|list<string>|null Abandoned packages to ignore. */
    public ?array $ignoreAbandoned = null;
}
