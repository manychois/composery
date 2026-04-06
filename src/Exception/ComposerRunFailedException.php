<?php

declare(strict_types=1);

namespace Manychois\Composery\Exception;

use Manychois\Composery\Runner\ComposerResult;
use RuntimeException;

/**
 * Thrown when a Composer command exits with a non-zero exit code.
 */
final class ComposerRunFailedException extends RuntimeException
{
    /**
     * Creates a new exception for a failed Composer run.
     *
     * @param ComposerResult $result The result of the failed command.
     */
    public function __construct(public readonly ComposerResult $result)
    {
        parent::__construct(
            \sprintf('Composer command failed with exit code %d.', $result->exitCode()),
        );
    }
}
