<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Config;

use JsonSerializable;
use Manychois\Composery\Schema\JsonParser;
use Override;

/**
 * Represents filter configuration for Composer.
 */
final class FilterConfig implements JsonSerializable
{
    /**
     * Parses a decoded JSON object into a new instance.
     *
     * @param array<mixed, mixed> $json
     */
    public static function parse(array $json): self
    {
        $self = new self();
        $self->ignoreUnreachable = JsonParser::optionalBool($json['ignore-unreachable'] ?? null);
        $self->unfilteredPackages = JsonParser::stringList($json['unfiltered-packages'] ?? null);
        $self->sources = JsonParser::mixedMap($json['sources'] ?? null);

        return $self;
    }

    /** Whether to ignore unreachable repositories. */
    public ?bool $ignoreUnreachable = null;

    /** @var list<string> Packages that should not be filtered. */
    public array $unfilteredPackages = [];

    /** @var array<string, mixed> Source filter configuration. */
    public array $sources = [];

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
        if ($this->ignoreUnreachable !== null) {
            $result['ignore-unreachable'] = $this->ignoreUnreachable;
        }
        if ($this->unfilteredPackages !== []) {
            $result['unfiltered-packages'] = $this->unfilteredPackages;
        }
        if ($this->sources !== []) {
            $result['sources'] = $this->sources;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
