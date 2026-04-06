<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

use JsonSerializable;
use Override;

/**
 * Represents a configure option for a PHP extension build.
 */
final class ConfigureOption implements JsonSerializable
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
        $self->needsValue = ($json['needs-value'] ?? false) === true;
        $self->description = JsonParser::optionalString($json['description'] ?? null);

        return $self;
    }

    /** The option name. */
    public string $name = '';

    /** Whether the option requires a value. */
    public bool $needsValue = false;

    /** Description of the option. */
    public ?string $description = null;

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
        if ($this->needsValue) {
            $result['needs-value'] = true;
        }
        if ($this->description !== null) {
            $result['description'] = $this->description;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
