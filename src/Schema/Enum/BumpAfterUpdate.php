<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Enum;

/**
 * Controls whether version constraints are bumped after update.
 */
enum BumpAfterUpdate: string
{
    case Enabled = '1';
    case Disabled = '0';
    case Dev = 'dev';
    case NoDev = 'no-dev';
}
