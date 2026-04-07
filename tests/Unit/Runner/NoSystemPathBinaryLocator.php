<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Runner;

use Manychois\Composery\Runner\BinaryLocator;

/**
 * Test double that disables system PATH resolution.
 */
final class NoSystemPathBinaryLocator extends BinaryLocator
{
    /**
     * @inheritDoc
     */
    protected function fromSystemPath(): ?string
    {
        return null;
    }
}
