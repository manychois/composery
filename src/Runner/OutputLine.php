<?php

declare(strict_types=1);

namespace Manychois\Composery\Runner;

/**
 * A single line of output from a Composer process.
 */
final class OutputLine
{
    /**
     * Creates a new output line.
     *
     * @param string $content The text content of the line.
     * @param OutputSource $source The stream this line originated from.
     * @param float $timestamp The microtime when this line was captured.
     */
    public function __construct(
        public readonly string $content,
        public readonly OutputSource $source,
        public readonly float $timestamp,
    ) {
    }
}
