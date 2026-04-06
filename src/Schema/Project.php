<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

use Manychois\Composery\Schema\Config\ProjectConfig;
use Manychois\Composery\Schema\Enum\MinimumStability;

/**
 * Represents a strongly-typed composer.json project manifest.
 */
final class Project
{
    /** The package name (vendor/name). */
    public ?string $name = null;

    /** A short description of the package. */
    public ?string $description = null;

    /** @var string|list<string> The license identifier(s). */
    public string|array $license = [];

    /** The package type (e.g. library, project, metapackage, composer-plugin). */
    public ?string $type = null;

    /** @var string|bool|null Whether the package is abandoned, or a replacement package name. */
    public string|bool|null $abandoned = null;

    /** The version of the package. */
    public ?string $version = null;

    /** Whether this is the default branch. */
    public ?bool $defaultBranch = null;

    /** @var list<string> Keywords related to the package. */
    public array $keywords = [];

    /** Path to the readme file. */
    public ?string $readme = null;

    /** Release date in ISO 8601 format. */
    public ?string $time = null;

    /** URL to the package homepage. */
    public ?string $homepage = null;

    /** Support information. */
    public ?Support $support = null;

    /** @var list<Author> List of authors. */
    public array $authors = [];

    /** @var list<Funding> Funding options for the package. */
    public array $funding = [];

    /** @var array<string, string> Required packages and their version constraints. */
    public array $require = [];

    /** @var array<string, string> Development-only required packages. */
    public array $requireDev = [];

    /** @var array<string, string> Packages this package replaces. */
    public array $replace = [];

    /** @var array<string, string> Packages that conflict with this package. */
    public array $conflict = [];

    /** @var array<string, string> Virtual packages this package provides. */
    public array $provide = [];

    /** @var array<string, string> Suggested packages that enhance this package. */
    public array $suggest = [];

    /**
     * @var list<mixed>
     * Additional repositories.
     */
    public array $repositories = [];

    /** The minimum stability level. */
    public ?MinimumStability $minimumStability = null;

    /** Whether to prefer stable versions. */
    public ?bool $preferStable = null;

    /** Autoload rules for the package. */
    public ?Autoload $autoload = null;

    /** Development autoload rules. */
    public ?AutoloadDev $autoloadDev = null;

    /** @var list<string> Directories to search for autoloaded classes (deprecated). */
    public array $includePath = [];

    /** Target directory for installation (deprecated). */
    public ?string $targetDir = null;

    /** @var string|list<string> Binaries provided by the package. */
    public string|array $bin = [];

    /** Composer configuration. */
    public ?ProjectConfig $config = null;

    /** Script listeners for Composer events. */
    public ?Scripts $scripts = null;

    /**
     * @var array<string, mixed>|list<mixed>
     * Arbitrary extra data for plugins.
     */
    public array $extra = [];

    /** Archive options for distribution. */
    public ?Archive $archive = null;

    /** PHP extension package settings. */
    public ?PhpExt $phpExt = null;

    /** Source distribution information. */
    public ?Source $source = null;

    /** Dist distribution information. */
    public ?Dist $dist = null;

    /** @var list<string> Branch names that are not feature branches. */
    public array $nonFeatureBranches = [];

    /** @var string|list<string> Freeform comments. */
    public string|array $comment = [];
}
