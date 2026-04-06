<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Config;

/**
 * Represents Bitbucket OAuth credentials.
 */
final class BitbucketOauth
{
    /** The consumer key. */
    public string $consumerKey = '';

    /** The consumer secret. */
    public string $consumerSecret = '';

    /** The access token. */
    public ?string $accessToken = null;

    /** Token expiration timestamp. */
    public ?string $accessTokenExpiration = null;
}
