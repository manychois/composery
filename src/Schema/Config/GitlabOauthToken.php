<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Config;

use JsonSerializable;
use Manychois\Composery\Schema\JsonParser;
use Override;

/**
 * Represents a GitLab OAuth token.
 */
final class GitlabOauthToken implements JsonSerializable
{
    /**
     * Parses a decoded JSON object into a new instance.
     *
     * @param array<mixed, mixed> $json
     */
    public static function parse(array $json): self
    {
        $self = new self();
        $self->token = \is_string($json['token'] ?? null) ? $json['token'] : '';
        $self->expiresAt = JsonParser::optionalString($json['expires-at'] ?? null);
        $self->refreshToken = JsonParser::optionalString($json['refresh-token'] ?? null);

        return $self;
    }

    /** The OAuth token. */
    public string $token = '';

    /** Token expiration date. */
    public ?string $expiresAt = null;

    /** The refresh token. */
    public ?string $refreshToken = null;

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
        if ($this->token !== '') {
            $result['token'] = $this->token;
        }
        if ($this->expiresAt !== null) {
            $result['expires-at'] = $this->expiresAt;
        }
        if ($this->refreshToken !== null) {
            $result['refresh-token'] = $this->refreshToken;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
