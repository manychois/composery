<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

/**
 * Represents autoload rules for a package.
 */
final class Autoload
{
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
}
