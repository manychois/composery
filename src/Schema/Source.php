<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

/**
 * Represents the source distribution of a package.
 */
final class Source
{
    /** The source type (e.g. git, svn, hg). */
    public string $type = '';

    /** The source URL. */
    public string $url = '';

    /** The source reference (e.g. branch, tag, commit hash). */
    public string $reference = '';

    /** @var list<mixed> List of mirrors. */
    public array $mirrors = [];
}
