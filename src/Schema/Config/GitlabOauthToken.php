<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Config;

/**
 * Represents a GitLab OAuth token.
 */
final class GitlabOauthToken
{
    /** The OAuth token. */
    public string $token = '';

    /** Token expiration date. */
    public ?string $expiresAt = null;

    /** The refresh token. */
    public ?string $refreshToken = null;
}
