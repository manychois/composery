<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Config;

/**
 * Represents a GitLab access token with associated username.
 */
final class GitlabAccessToken
{
    /** The GitLab username. */
    public string $username = '';

    /** The access token. */
    public string $token = '';
}
