<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Enum;

/**
 * Audit policy for handling abandoned or filtered packages.
 */
enum AuditPolicy: string
{
    case Ignore = 'ignore';
    case Report = 'report';
    case Fail = 'fail';
}
