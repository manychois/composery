<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

use JsonSerializable;
use Override;

/**
 * Represents settings for PHP extension packages.
 */
final class PhpExt implements JsonSerializable
{
    /**
     * Parses a decoded JSON object into a new instance.
     *
     * @param array<mixed, mixed> $json
     */
    public static function parse(array $json): self
    {
        $self = new self();
        $self->extensionName = JsonParser::optionalString($json['extension-name'] ?? null);
        $self->priority = JsonParser::optionalInt($json['priority'] ?? null);
        $self->supportZts = ($json['support-zts'] ?? true) === true;
        $self->supportNts = ($json['support-nts'] ?? true) === true;
        $self->buildPath = JsonParser::optionalString($json['build-path'] ?? null);
        $self->downloadUrlMethod = JsonParser::stringOrStringList($json['download-url-method'] ?? []);
        $self->osFamilies = JsonParser::stringList($json['os-families'] ?? null);
        $self->osFamiliesExclude = JsonParser::stringList($json['os-families-exclude'] ?? null);

        $configureOptions = $json['configure-options'] ?? [];
        if (\is_array($configureOptions)) {
            foreach ($configureOptions as $option) {
                if (\is_array($option)) {
                    $self->configureOptions[] = ConfigureOption::parse($option);
                }
            }
        }

        return $self;
    }

    /** The extension name (e.g. ext-xdebug). */
    public ?string $extensionName = null;

    /** Extension loading priority (10-99, default 80). */
    public ?int $priority = null;

    /** Whether the extension supports ZTS (Zend Thread Safety). */
    public bool $supportZts = true;

    /** Whether the extension supports NTS (Non-Thread Safe). */
    public bool $supportNts = true;

    /** The build path for the extension, or null for default. */
    public ?string $buildPath = null;

    /** @var string|list<string> Download method(s) for the extension. */
    public string|array $downloadUrlMethod = [];

    /** @var list<string> OS families the extension supports. */
    public array $osFamilies = [];

    /** @var list<string> OS families the extension does not support. */
    public array $osFamiliesExclude = [];

    /** @var list<ConfigureOption> Configure options for building the extension. */
    public array $configureOptions = [];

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
        if ($this->extensionName !== null) {
            $result['extension-name'] = $this->extensionName;
        }
        if ($this->priority !== null) {
            $result['priority'] = $this->priority;
        }
        if (!$this->supportZts) {
            $result['support-zts'] = false;
        }
        if (!$this->supportNts) {
            $result['support-nts'] = false;
        }
        if ($this->buildPath !== null) {
            $result['build-path'] = $this->buildPath;
        }
        if ($this->downloadUrlMethod !== []) {
            $result['download-url-method'] = $this->downloadUrlMethod;
        }
        if ($this->osFamilies !== []) {
            $result['os-families'] = $this->osFamilies;
        }
        if ($this->osFamiliesExclude !== []) {
            $result['os-families-exclude'] = $this->osFamiliesExclude;
        }
        if ($this->configureOptions !== []) {
            $result['configure-options'] = $this->configureOptions;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
