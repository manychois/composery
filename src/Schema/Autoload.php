<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

use JsonSerializable;
use Override;

/**
 * Represents autoload rules for a package.
 */
final class Autoload implements JsonSerializable
{
    /**
     * Parses a decoded JSON object into a new instance.
     *
     * @param array<mixed, mixed> $json
     */
    public static function parse(array $json): self
    {
        $self = new self();
        $self->psr0 = self::parseNamespaceMap($json['psr-0'] ?? null);
        $self->psr4 = self::parseNamespaceMap($json['psr-4'] ?? null);
        $self->classmap = JsonParser::stringList($json['classmap'] ?? null);
        $self->files = JsonParser::stringList($json['files'] ?? null);
        $self->excludeFromClassmap = JsonParser::stringList($json['exclude-from-classmap'] ?? null);

        return $self;
    }

    /**
     * Parses a PSR-0/PSR-4 namespace-to-directory mapping.
     *
     * @return array<string, string|list<string>>
     */
    private static function parseNamespaceMap(mixed $v): array
    {
        if (!\is_array($v)) {
            return [];
        }
        $result = [];
        foreach ($v as $k => $val) {
            if (!\is_string($k)) {
                continue;
            }
            if (\is_string($val)) {
                $result[$k] = $val;
            } elseif (\is_array($val)) {
                $result[$k] = \array_values(\array_filter($val, \is_string(...)));
            }
        }
        return $result;
    }

    /** @var array<string, string|list<string>> PSR-0 autoloading rules mapping namespaces to directories. */
    public array $psr0 = [];

    /** @var array<string, string|list<string>> PSR-4 autoloading rules mapping namespaces to directories. */
    public array $psr4 = [];

    /** @var list<string> Paths that contain classes to be included in the class-map generation process. */
    public array $classmap = [];

    /** @var list<string> Files that are always required on every request. */
    public array $files = [];

    /** @var list<string> Patterns to exclude from autoload classmap generation. */
    public array $excludeFromClassmap = [];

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
        if ($this->psr0 !== []) {
            $result['psr-0'] = $this->psr0;
        }
        if ($this->psr4 !== []) {
            $result['psr-4'] = $this->psr4;
        }
        if ($this->classmap !== []) {
            $result['classmap'] = $this->classmap;
        }
        if ($this->files !== []) {
            $result['files'] = $this->files;
        }
        if ($this->excludeFromClassmap !== []) {
            $result['exclude-from-classmap'] = $this->excludeFromClassmap;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
