<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Config;

use JsonSerializable;
use Override;

/**
 * Represents a GitLab access token with associated username.
 */
final class GitlabAccessToken implements JsonSerializable
{
    /**
     * Parses a decoded JSON object into a new instance.
     *
     * @param array<mixed, mixed> $json
     */
    public static function parse(array $json): self
    {
        $self = new self();
        $self->username = \is_string($json['username'] ?? null) ? $json['username'] : '';
        $self->token = \is_string($json['token'] ?? null) ? $json['token'] : '';

        return $self;
    }

    /** The GitLab username. */
    public string $username = '';

    /** The access token. */
    public string $token = '';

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
        if ($this->username !== '') {
            $result['username'] = $this->username;
        }
        if ($this->token !== '') {
            $result['token'] = $this->token;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
