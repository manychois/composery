<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

use JsonSerializable;
use Override;

/**
 * Represents a funding option for the package.
 */
final class Funding implements JsonSerializable
{
    /**
     * Parses a decoded JSON object into a new instance.
     *
     * @param array<mixed, mixed> $json
     */
    public static function parse(array $json): self
    {
        $self = new self();
        $self->type = JsonParser::optionalString($json['type'] ?? null);
        $self->url = JsonParser::optionalString($json['url'] ?? null);

        return $self;
    }

    /** Type of funding or platform through which funding is possible. */
    public ?string $type = null;

    /** URL to a website with details on funding. */
    public ?string $url = null;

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
        if ($this->type !== null) {
            $result['type'] = $this->type;
        }
        if ($this->url !== null) {
            $result['url'] = $this->url;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
