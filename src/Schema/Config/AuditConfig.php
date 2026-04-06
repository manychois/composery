<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Config;

use JsonSerializable;
use Manychois\Composery\Schema\Enum\AuditPolicy;
use Manychois\Composery\Schema\JsonParser;
use Override;

/**
 * Represents audit configuration for Composer.
 */
final class AuditConfig implements JsonSerializable
{
    /**
     * Parses a decoded JSON object into a new instance.
     *
     * @param array<mixed, mixed> $json
     */
    public static function parse(array $json): self
    {
        $self = new self();

        $ignore = $json['ignore'] ?? null;
        if (\is_array($ignore)) {
            $self->ignore = \array_is_list($ignore)
                ? JsonParser::stringList($ignore)
                : JsonParser::stringMap($ignore);
        }

        $abandoned = $json['abandoned'] ?? null;
        if (\is_string($abandoned)) {
            $self->abandoned = AuditPolicy::from($abandoned);
        }

        $filtered = $json['filtered'] ?? null;
        if (\is_string($filtered)) {
            $self->filtered = AuditPolicy::from($filtered);
        }

        $ignoreSeverity = $json['ignore-severity'] ?? null;
        if (\is_array($ignoreSeverity)) {
            $self->ignoreSeverity = \array_is_list($ignoreSeverity)
                ? JsonParser::stringList($ignoreSeverity)
                : JsonParser::stringMap($ignoreSeverity);
        }

        $self->ignoreUnreachable = JsonParser::optionalBool($json['ignore-unreachable'] ?? null);
        $self->blockInsecure = JsonParser::optionalBool($json['block-insecure'] ?? null);
        $self->blockAbandoned = JsonParser::optionalBool($json['block-abandoned'] ?? null);

        $ignoreAbandoned = $json['ignore-abandoned'] ?? null;
        if (\is_array($ignoreAbandoned)) {
            $self->ignoreAbandoned = \array_is_list($ignoreAbandoned)
                ? JsonParser::stringList($ignoreAbandoned)
                : JsonParser::stringMap($ignoreAbandoned);
        }

        return $self;
    }

    /** @var array<string, string>|list<string>|null Advisories to ignore. */
    public ?array $ignore = null;

    /** Policy for handling abandoned packages. */
    public ?AuditPolicy $abandoned = null;

    /** Policy for handling filtered advisories. */
    public ?AuditPolicy $filtered = null;

    /** @var array<string, string>|list<string>|null Severity levels to ignore. */
    public ?array $ignoreSeverity = null;

    /** Whether to ignore unreachable advisories. */
    public ?bool $ignoreUnreachable = null;

    /** Whether to block insecure packages. */
    public ?bool $blockInsecure = null;

    /** Whether to block abandoned packages. */
    public ?bool $blockAbandoned = null;

    /** @var array<string, string>|list<string>|null Abandoned packages to ignore. */
    public ?array $ignoreAbandoned = null;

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
        if ($this->ignore !== null && $this->ignore !== []) {
            $result['ignore'] = $this->ignore;
        }
        if ($this->abandoned !== null) {
            $result['abandoned'] = $this->abandoned->value;
        }
        if ($this->filtered !== null) {
            $result['filtered'] = $this->filtered->value;
        }
        if ($this->ignoreSeverity !== null && $this->ignoreSeverity !== []) {
            $result['ignore-severity'] = $this->ignoreSeverity;
        }
        if ($this->ignoreUnreachable !== null) {
            $result['ignore-unreachable'] = $this->ignoreUnreachable;
        }
        if ($this->blockInsecure !== null) {
            $result['block-insecure'] = $this->blockInsecure;
        }
        if ($this->blockAbandoned !== null) {
            $result['block-abandoned'] = $this->blockAbandoned;
        }
        if ($this->ignoreAbandoned !== null && $this->ignoreAbandoned !== []) {
            $result['ignore-abandoned'] = $this->ignoreAbandoned;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
