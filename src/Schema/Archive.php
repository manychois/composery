<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

use JsonSerializable;
use Override;

/**
 * Represents options for creating package archives for distribution.
 */
final class Archive implements JsonSerializable
{
    /**
     * Parses a decoded JSON object into a new instance.
     *
     * @param array<mixed, mixed> $json
     */
    public static function parse(array $json): self
    {
        $self = new self();
        $self->name = JsonParser::optionalString($json['name'] ?? null);
        $self->exclude = JsonParser::stringList($json['exclude'] ?? null);

        return $self;
    }

    /** A base name for the archive. */
    public ?string $name = null;

    /**
     * A list of patterns for paths to exclude or include if prefixed with an exclamation mark.
     *
     * @var list<string>
     */
    public array $exclude = [];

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
        if ($this->name !== null) {
            $result['name'] = $this->name;
        }
        if ($this->exclude !== []) {
            $result['exclude'] = $this->exclude;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
