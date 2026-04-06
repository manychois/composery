<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Enum;

/**
 * Protocol to use for GitLab repository cloning.
 */
enum GitlabProtocol: string
{
    case Git = 'git';
    case Http = 'http';
    case Https = 'https';
}
