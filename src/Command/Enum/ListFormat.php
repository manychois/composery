<?php

declare(strict_types=1);

namespace Manychois\Composery\Command\Enum;

/**
 * Output format for list-style Composer commands.
 */
enum ListFormat: string
{
    case Text = 'text';
    case Json = 'json';
}
