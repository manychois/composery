<?php

declare(strict_types=1);

namespace Manychois\Composery\Exception;

use RuntimeException;

/**
 * Thrown when the Composer binary cannot be located.
 */
final class ComposerNotFoundException extends RuntimeException
{
}
