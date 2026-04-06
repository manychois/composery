<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Config;

/**
 * Represents a Forgejo access token with associated username.
 */
final class ForgejoToken
{
    /** The Forgejo username. */
    public string $username = '';

    /** The access token. */
    public string $token = '';
}
