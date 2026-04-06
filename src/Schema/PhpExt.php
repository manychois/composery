<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

/**
 * Represents settings for PHP extension packages.
 */
final class PhpExt
{
    /** The extension name (e.g. ext-xdebug). */
    public ?string $extensionName = null;

    /** Extension loading priority (10-99, default 80). */
    public ?int $priority = null;

    /** Whether the extension supports ZTS (Zend Thread Safety). */
    public bool $supportZts = true;

    /** Whether the extension supports NTS (Non-Thread Safe). */
    public bool $supportNts = true;

    /** The build path for the extension, or null for default. */
    public ?string $buildPath = null;

    /** @var string|list<string> Download method(s) for the extension. */
    public string|array $downloadUrlMethod = [];

    /** @var list<string> OS families the extension supports. */
    public array $osFamilies = [];

    /** @var list<string> OS families the extension does not support. */
    public array $osFamiliesExclude = [];

    /** @var list<ConfigureOption> Configure options for building the extension. */
    public array $configureOptions = [];
}
