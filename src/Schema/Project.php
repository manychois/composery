<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

use JsonSerializable;
use Manychois\Composery\Schema\Config\ProjectConfig;
use Manychois\Composery\Schema\Enum\MinimumStability;
use Override;

/**
 * Represents a strongly-typed composer.json project manifest.
 */
final class Project implements JsonSerializable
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
        $self->description = JsonParser::optionalString($json['description'] ?? null);
        $self->license = JsonParser::stringOrStringList($json['license'] ?? []);
        $self->type = JsonParser::optionalString($json['type'] ?? null);

        $abandoned = $json['abandoned'] ?? null;
        if (\is_string($abandoned) || \is_bool($abandoned)) {
            $self->abandoned = $abandoned;
        }

        $self->version = JsonParser::optionalString($json['version'] ?? null);
        $self->defaultBranch = JsonParser::optionalBool($json['default-branch'] ?? null);
        $self->keywords = JsonParser::stringList($json['keywords'] ?? null);
        $self->readme = JsonParser::optionalString($json['readme'] ?? null);
        $self->time = JsonParser::optionalString($json['time'] ?? null);
        $self->homepage = JsonParser::optionalString($json['homepage'] ?? null);

        $support = $json['support'] ?? null;
        if (\is_array($support)) {
            $self->support = Support::parse($support);
        }

        $authors = $json['authors'] ?? null;
        if (\is_array($authors)) {
            foreach ($authors as $author) {
                if (\is_array($author)) {
                    $self->authors[] = Author::parse($author);
                }
            }
        }

        $funding = $json['funding'] ?? null;
        if (\is_array($funding)) {
            foreach ($funding as $fund) {
                if (\is_array($fund)) {
                    $self->funding[] = Funding::parse($fund);
                }
            }
        }

        $self->require = JsonParser::stringMap($json['require'] ?? null);
        $self->requireDev = JsonParser::stringMap($json['require-dev'] ?? null);
        $self->replace = JsonParser::stringMap($json['replace'] ?? null);
        $self->conflict = JsonParser::stringMap($json['conflict'] ?? null);
        $self->provide = JsonParser::stringMap($json['provide'] ?? null);
        $self->suggest = JsonParser::stringMap($json['suggest'] ?? null);
        $self->repositories = JsonParser::mixedList($json['repositories'] ?? null);

        $minimumStability = $json['minimum-stability'] ?? null;
        if (\is_string($minimumStability)) {
            $self->minimumStability = MinimumStability::from($minimumStability);
        }

        $self->preferStable = JsonParser::optionalBool($json['prefer-stable'] ?? null);

        $autoload = $json['autoload'] ?? null;
        if (\is_array($autoload)) {
            $self->autoload = Autoload::parse($autoload);
        }

        $autoloadDev = $json['autoload-dev'] ?? null;
        if (\is_array($autoloadDev)) {
            $self->autoloadDev = AutoloadDev::parse($autoloadDev);
        }

        $self->includePath = JsonParser::stringList($json['include-path'] ?? null);
        $self->targetDir = JsonParser::optionalString($json['target-dir'] ?? null);
        $self->bin = JsonParser::stringOrStringList($json['bin'] ?? []);

        $config = $json['config'] ?? null;
        if (\is_array($config)) {
            $self->config = ProjectConfig::parse($config);
        }

        $scripts = $json['scripts'] ?? null;
        if (\is_array($scripts)) {
            $self->scripts = Scripts::parse($scripts);
        }

        $scriptsDescriptions = $json['scripts-descriptions'] ?? null;
        if (\is_array($scriptsDescriptions)) {
            $self->scripts ??= new Scripts();
            $self->scripts->descriptions = JsonParser::stringMap($scriptsDescriptions);
        }

        $scriptsAliases = $json['scripts-aliases'] ?? null;
        if (\is_array($scriptsAliases)) {
            $self->scripts ??= new Scripts();
            $self->scripts->aliases = self::parseScriptsAliases($scriptsAliases);
        }

        $extra = $json['extra'] ?? null;
        if (\is_array($extra)) {
            $self->extra = \array_is_list($extra)
                ? $extra
                : JsonParser::mixedMap($extra);
        }

        $archive = $json['archive'] ?? null;
        if (\is_array($archive)) {
            $self->archive = Archive::parse($archive);
        }

        $phpExt = $json['php-ext'] ?? null;
        if (\is_array($phpExt)) {
            $self->phpExt = PhpExt::parse($phpExt);
        }

        $source = $json['source'] ?? null;
        if (\is_array($source)) {
            $self->source = Source::parse($source);
        }

        $dist = $json['dist'] ?? null;
        if (\is_array($dist)) {
            $self->dist = Dist::parse($dist);
        }

        $self->nonFeatureBranches = JsonParser::stringList($json['non-feature-branches'] ?? null);
        $self->comment = JsonParser::stringOrStringList($json['_comment'] ?? []);

        return $self;
    }

    /**
     * Parses script aliases mapping command names to lists of alias strings.
     *
     * @param array<mixed, mixed> $v
     *
     * @return array<string, list<string>>
     */
    private static function parseScriptsAliases(array $v): array
    {
        $result = [];
        foreach ($v as $k => $val) {
            if (\is_string($k) && \is_array($val)) {
                $result[$k] = \array_values(\array_filter($val, \is_string(...)));
            }
        }
        return $result;
    }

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

        if ($this->comment !== []) {
            $result['_comment'] = $this->comment;
        }
        if ($this->name !== null) {
            $result['name'] = $this->name;
        }
        if ($this->description !== null) {
            $result['description'] = $this->description;
        }
        if ($this->license !== []) {
            $result['license'] = $this->license;
        }
        if ($this->type !== null) {
            $result['type'] = $this->type;
        }
        if ($this->abandoned !== null) {
            $result['abandoned'] = $this->abandoned;
        }
        if ($this->version !== null) {
            $result['version'] = $this->version;
        }
        if ($this->defaultBranch !== null) {
            $result['default-branch'] = $this->defaultBranch;
        }
        if ($this->keywords !== []) {
            $result['keywords'] = $this->keywords;
        }
        if ($this->readme !== null) {
            $result['readme'] = $this->readme;
        }
        if ($this->time !== null) {
            $result['time'] = $this->time;
        }
        if ($this->homepage !== null) {
            $result['homepage'] = $this->homepage;
        }
        if ($this->support !== null) {
            $result['support'] = $this->support;
        }
        if ($this->authors !== []) {
            $result['authors'] = $this->authors;
        }
        if ($this->funding !== []) {
            $result['funding'] = $this->funding;
        }
        if ($this->require !== []) {
            $result['require'] = $this->require;
        }
        if ($this->requireDev !== []) {
            $result['require-dev'] = $this->requireDev;
        }
        if ($this->replace !== []) {
            $result['replace'] = $this->replace;
        }
        if ($this->conflict !== []) {
            $result['conflict'] = $this->conflict;
        }
        if ($this->provide !== []) {
            $result['provide'] = $this->provide;
        }
        if ($this->suggest !== []) {
            $result['suggest'] = $this->suggest;
        }
        if ($this->repositories !== []) {
            $result['repositories'] = $this->repositories;
        }
        if ($this->minimumStability !== null) {
            $result['minimum-stability'] = $this->minimumStability->value;
        }
        if ($this->preferStable !== null) {
            $result['prefer-stable'] = $this->preferStable;
        }
        if ($this->autoload !== null) {
            $result['autoload'] = $this->autoload;
        }
        if ($this->autoloadDev !== null) {
            $result['autoload-dev'] = $this->autoloadDev;
        }
        if ($this->includePath !== []) {
            $result['include-path'] = $this->includePath;
        }
        if ($this->targetDir !== null) {
            $result['target-dir'] = $this->targetDir;
        }
        if ($this->bin !== []) {
            $result['bin'] = $this->bin;
        }
        if ($this->config !== null) {
            $result['config'] = $this->config;
        }
        if ($this->scripts !== null) {
            $result['scripts'] = $this->scripts;
            if ($this->scripts->descriptions !== []) {
                $result['scripts-descriptions'] = $this->scripts->descriptions;
            }
            if ($this->scripts->aliases !== []) {
                $result['scripts-aliases'] = $this->scripts->aliases;
            }
        }
        if ($this->extra !== []) {
            $result['extra'] = \array_is_list($this->extra) ? $this->extra : $this->extra;
        }
        if ($this->archive !== null) {
            $result['archive'] = $this->archive;
        }
        if ($this->phpExt !== null) {
            $result['php-ext'] = $this->phpExt;
        }
        if ($this->source !== null) {
            $result['source'] = $this->source;
        }
        if ($this->dist !== null) {
            $result['dist'] = $this->dist;
        }
        if ($this->nonFeatureBranches !== []) {
            $result['non-feature-branches'] = $this->nonFeatureBranches;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
