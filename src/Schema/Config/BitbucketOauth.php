<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Config;

use JsonSerializable;
use Manychois\Composery\Schema\JsonParser;
use Override;

/**
 * Represents Bitbucket OAuth credentials.
 */
final class BitbucketOauth implements JsonSerializable
{
    /**
     * Parses a decoded JSON object into a new instance.
     *
     * @param array<mixed, mixed> $json
     */
    public static function parse(array $json): self
    {
        $self = new self();
        $self->consumerKey = \is_string($json['consumer-key'] ?? null) ? $json['consumer-key'] : '';
        $self->consumerSecret = \is_string($json['consumer-secret'] ?? null) ? $json['consumer-secret'] : '';
        $self->accessToken = JsonParser::optionalString($json['access-token'] ?? null);
        $self->accessTokenExpiration = JsonParser::optionalString($json['access-token-expiration'] ?? null);

        return $self;
    }

    /** The consumer key. */
    public string $consumerKey = '';

    /** The consumer secret. */
    public string $consumerSecret = '';

    /** The access token. */
    public ?string $accessToken = null;

    /** Token expiration timestamp. */
    public ?string $accessTokenExpiration = null;

    #region implements JsonSerializable

    /**
     * @inheritDoc
     *
     * @return array<string, mixed>
     */
    #[Override]
    public function jsonSerialize(): mixed
    {
        $result = [];
        if ($this->consumerKey !== '') {
            $result['consumer-key'] = $this->consumerKey;
        }
        if ($this->consumerSecret !== '') {
            $result['consumer-secret'] = $this->consumerSecret;
        }
        if ($this->accessToken !== null) {
            $result['access-token'] = $this->accessToken;
        }
        if ($this->accessTokenExpiration !== null) {
            $result['access-token-expiration'] = $this->accessTokenExpiration;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
