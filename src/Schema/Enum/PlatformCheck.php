<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Enum;

/**
 * Platform requirements checking mode.
 */
enum PlatformCheck: string
{
    case Enabled = '1';
    case Disabled = '0';
    case PhpOnly = 'php-only';
}
