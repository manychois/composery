<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

/**
 * Represents the dist distribution of a package.
 */
final class Dist
{
    /** The dist type (e.g. zip, tar). */
    public string $type = '';

    /** The dist URL. */
    public string $url = '';

    /** The dist reference. */
    public ?string $reference = null;

    /** The SHA checksum of the dist. */
    public ?string $shasum = null;

    /** @var list<mixed> List of mirrors. */
    public array $mirrors = [];
}
