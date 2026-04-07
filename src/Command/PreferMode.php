<?php

declare(strict_types=1);

namespace Manychois\Composery\Command;

/**
 * Preferred package installation source.
 */
enum PreferMode: string
{
    case Dist = '--prefer-dist';
    case Source = '--prefer-source';
    case None = '';
}
