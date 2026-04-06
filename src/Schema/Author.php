<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

use JsonSerializable;
use Override;

/**
 * Represents a package author.
 */
final class Author implements JsonSerializable
{
    /**
     * Parses a decoded JSON object into a new instance.
     *
     * @param array<mixed, mixed> $json
     */
    public static function parse(array $json): self
    {
        $self = new self();
        $self->name = \is_string($json['name'] ?? null) ? $json['name'] : '';
        $self->email = JsonParser::optionalString($json['email'] ?? null);
        $self->homepage = JsonParser::optionalString($json['homepage'] ?? null);
        $self->role = JsonParser::optionalString($json['role'] ?? null);

        return $self;
    }

    /** Full name of the author. */
    public string $name = '';

    /** Email address of the author. */
    public ?string $email = null;

    /** Homepage URL for the author. */
    public ?string $homepage = null;

    /** Author's role in the project. */
    public ?string $role = null;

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
        if ($this->name !== '') {
            $result['name'] = $this->name;
        }
        if ($this->email !== null) {
            $result['email'] = $this->email;
        }
        if ($this->homepage !== null) {
            $result['homepage'] = $this->homepage;
        }
        if ($this->role !== null) {
            $result['role'] = $this->role;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
