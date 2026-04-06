<?php

declare(strict_types=1);

namespace Manychois\Composery\Command\Options;

use Manychois\Composery\Schema\Enum\MinimumStability;
use Override;

/**
 * Options for the `composer init` command.
 */
final class InitOptions extends AbstractGlobalOption
{
    /** @var ?string Name of the package (e.g. vendor/project). */
    public ?string $name = null;

    /** @var ?string Description of the package. */
    public ?string $description = null;

    /** @var ?string Author name of the package (e.g. "Name <email>"). */
    public ?string $author = null;

    /** @var ?string Type of the package. */
    public ?string $type = null;

    /** @var ?string Homepage URL of the package. */
    public ?string $homepage = null;

    /**
     * @var list<string> Packages to require with version constraints (e.g. "foo/bar:1.0.0").
     *                   Produces one `--require=` per entry.
     */
    public array $require = [];

    /**
     * @var list<string> Development requirements. Produces one `--require-dev=` per entry.
     */
    public array $requireDev = [];

    /** @var ?MinimumStability Minimum stability level for packages. */
    public ?MinimumStability $stability = null;

    /** @var ?string License identifier of the package. */
    public ?string $license = null;

    /**
     * @var list<string> Custom repository URLs or JSON strings.
     *                   Produces one `--repository=` per entry.
     */
    public array $repository = [];

    /** @var ?string Relative path to add as a PSR-4 autoload mapping (e.g. "src/"). */
    public ?string $autoload = null;

    #region extends AbstractGlobalOption

    /**
     * @inheritDoc
     */
    #[Override]
    public function toArgs(): array
    {
        $args = [];

        if ($this->name !== null) {
            $args[] = '--name=' . $this->name;
        }
        if ($this->description !== null) {
            $args[] = '--description=' . $this->description;
        }
        if ($this->author !== null) {
            $args[] = '--author=' . $this->author;
        }
        if ($this->type !== null) {
            $args[] = '--type=' . $this->type;
        }
        if ($this->homepage !== null) {
            $args[] = '--homepage=' . $this->homepage;
        }
        foreach ($this->require as $package) {
            $args[] = '--require=' . $package;
        }
        foreach ($this->requireDev as $package) {
            $args[] = '--require-dev=' . $package;
        }
        if ($this->stability !== null) {
            $args[] = '--stability=' . $this->stability->value;
        }
        if ($this->license !== null) {
            $args[] = '--license=' . $this->license;
        }
        foreach ($this->repository as $repo) {
            $args[] = '--repository=' . $repo;
        }
        if ($this->autoload !== null) {
            $args[] = '--autoload=' . $this->autoload;
        }

        return [...$args, ...parent::toArgs()];
    }

    #endregion extends AbstractGlobalOption
}
