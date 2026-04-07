<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

use JsonSerializable;
use Override;

/**
 * Represents the source distribution of a package.
 */
final class Source implements JsonSerializable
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
        $self->reference = \is_string($json['reference'] ?? null) ? $json['reference'] : '';
        $self->mirrors = JsonParser::mixedList($json['mirrors'] ?? null);

        return $self;
    }

    /** The source type (e.g. git, svn, hg). */
    public string $type = '';

    /** The source URL. */
    public string $url = '';

    /** The source reference (e.g. branch, tag, commit hash). */
    public string $reference = '';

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
        if ($this->reference !== '') {
            $result['reference'] = $this->reference;
        }
        if ($this->mirrors !== []) {
            $result['mirrors'] = $this->mirrors;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
