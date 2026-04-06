<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

use JsonSerializable;
use Override;

/**
 * Represents the dist distribution of a package.
 */
final class Dist implements JsonSerializable
{
    /**
     * Parses a decoded JSON object into a new instance.
     *
     * @param array<mixed, mixed> $json
     */
    public static function parse(array $json): self
    {
        $self = new self();
        $self->type = \is_string($json['type'] ?? null) ? $json['type'] : '';
        $self->url = \is_string($json['url'] ?? null) ? $json['url'] : '';
        $self->reference = JsonParser::optionalString($json['reference'] ?? null);
        $self->shasum = JsonParser::optionalString($json['shasum'] ?? null);
        $self->mirrors = JsonParser::mixedList($json['mirrors'] ?? null);

        return $self;
    }

    /** The dist type (e.g. zip, tar). */
    public string $type = '';

    /** The dist URL. */
    public string $url = '';

    /** The dist reference. */
    public ?string $reference = null;

    /** The SHA checksum of the dist. */
    public ?string $shasum = null;

    /** @var list<mixed> List of mirrors. */
    public array $mirrors = [];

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
        if ($this->type !== '') {
            $result['type'] = $this->type;
        }
        if ($this->url !== '') {
            $result['url'] = $this->url;
        }
        if ($this->reference !== null) {
            $result['reference'] = $this->reference;
        }
        if ($this->shasum !== null) {
            $result['shasum'] = $this->shasum;
        }
        if ($this->mirrors !== []) {
            $result['mirrors'] = $this->mirrors;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
