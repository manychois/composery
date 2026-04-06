<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Enum;

/**
 * The minimum stability level packages must have to be installable.
 */
enum MinimumStability: string
{
    case Dev = 'dev';
    case Alpha = 'alpha';
    case Beta = 'beta';
    case Rc = 'rc';
    case Stable = 'stable';
}
