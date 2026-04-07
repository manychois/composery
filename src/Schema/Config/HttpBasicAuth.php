<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Config;

use JsonSerializable;
use Override;

/**
 * Represents HTTP basic authentication credentials.
 */
final class HttpBasicAuth implements JsonSerializable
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
        $self->password = \is_string($json['password'] ?? null) ? $json['password'] : '';

        return $self;
    }

    /** The username. */
    public string $username = '';

    /** The password. */
    public string $password = '';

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
        if ($this->password !== '') {
            $result['password'] = $this->password;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
