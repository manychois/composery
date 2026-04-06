<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Config;

/**
 * Represents HTTP basic authentication credentials.
 */
final class HttpBasicAuth
{
    /** The username. */
    public string $username = '';

    /** The password. */
    public string $password = '';
}
