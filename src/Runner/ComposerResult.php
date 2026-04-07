<?php

declare(strict_types=1);

namespace Manychois\Composery\Runner;

/**
 * Result of a completed Composer command execution.
 */
final class ComposerResult
{
    /**
     * Creates a new Composer result.
     *
     * @param int $exitCode The process exit code.
     * @param string $output The combined captured output.
     * @param float $duration The elapsed time in seconds.
     */
    public function __construct(
        private readonly int $exitCode,
        private readonly string $output,
        private readonly float $duration,
    ) {
    }

    /**
     * Returns whether the command completed successfully.
     */
    public function successful(): bool
    {
        return $this->exitCode === 0;
    }

    /**
     * Returns the process exit code.
     */
    public function exitCode(): int
    {
        return $this->exitCode;
    }

    /**
     * Returns the combined captured output.
     */
    public function output(): string
    {
        return $this->output;
    }

    /**
     * Returns the elapsed time in seconds.
     */
    public function duration(): float
    {
        return $this->duration;
    }
}
