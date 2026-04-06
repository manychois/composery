<?php

declare(strict_types=1);

namespace Manychois\Composery\Runner;

/**
 * Identifies the source stream of a Composer process output line.
 */
enum OutputSource
{
    case Stdout;
    case Stderr;
}
