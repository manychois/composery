<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Enum;

/**
 * Binary compatibility mode for installed binaries.
 */
enum BinCompat: string
{
    case Auto = 'auto';
    case Full = 'full';
    case Proxy = 'proxy';
    case Symlink = 'symlink';
}
