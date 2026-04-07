<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

use JsonSerializable;
use Override;

/**
 * Represents script listeners that will be executed before/after certain Composer events.
 */
final class Scripts implements JsonSerializable
{
    /**
     * Parses a decoded JSON object into a new instance.
     *
     * @param array<mixed, mixed> $json
     */
    public static function parse(array $json): self
    {
        $self = new self();
        $self->preInstallCmd = JsonParser::stringOrStringList($json['pre-install-cmd'] ?? []);
        $self->postInstallCmd = JsonParser::stringOrStringList($json['post-install-cmd'] ?? []);
        $self->preUpdateCmd = JsonParser::stringOrStringList($json['pre-update-cmd'] ?? []);
        $self->postUpdateCmd = JsonParser::stringOrStringList($json['post-update-cmd'] ?? []);
        $self->preStatusCmd = JsonParser::stringOrStringList($json['pre-status-cmd'] ?? []);
        $self->postStatusCmd = JsonParser::stringOrStringList($json['post-status-cmd'] ?? []);
        $self->prePackageInstall = JsonParser::stringOrStringList($json['pre-package-install'] ?? []);
        $self->postPackageInstall = JsonParser::stringOrStringList($json['post-package-install'] ?? []);
        $self->prePackageUpdate = JsonParser::stringOrStringList($json['pre-package-update'] ?? []);
        $self->postPackageUpdate = JsonParser::stringOrStringList($json['post-package-update'] ?? []);
        $self->prePackageUninstall = JsonParser::stringOrStringList($json['pre-package-uninstall'] ?? []);
        $self->postPackageUninstall = JsonParser::stringOrStringList($json['post-package-uninstall'] ?? []);
        $self->preAutoloadDump = JsonParser::stringOrStringList($json['pre-autoload-dump'] ?? []);
        $self->postAutoloadDump = JsonParser::stringOrStringList($json['post-autoload-dump'] ?? []);
        $self->postRootPackageInstall = JsonParser::stringOrStringList($json['post-root-package-install'] ?? []);
        $self->postCreateProjectCmd = JsonParser::stringOrStringList($json['post-create-project-cmd'] ?? []);

        return $self;
    }

    /** @var string|list<string> Scripts to run before the install command. */
    public string|array $preInstallCmd = [];

    /** @var string|list<string> Scripts to run after the install command. */
    public string|array $postInstallCmd = [];

    /** @var string|list<string> Scripts to run before the update command. */
    public string|array $preUpdateCmd = [];

    /** @var string|list<string> Scripts to run after the update command. */
    public string|array $postUpdateCmd = [];

    /** @var string|list<string> Scripts to run before the status command. */
    public string|array $preStatusCmd = [];

    /** @var string|list<string> Scripts to run after the status command. */
    public string|array $postStatusCmd = [];

    /** @var string|list<string> Scripts to run before a package is installed. */
    public string|array $prePackageInstall = [];

    /** @var string|list<string> Scripts to run after a package is installed. */
    public string|array $postPackageInstall = [];

    /** @var string|list<string> Scripts to run before a package is updated. */
    public string|array $prePackageUpdate = [];

    /** @var string|list<string> Scripts to run after a package is updated. */
    public string|array $postPackageUpdate = [];

    /** @var string|list<string> Scripts to run before a package is uninstalled. */
    public string|array $prePackageUninstall = [];

    /** @var string|list<string> Scripts to run after a package is uninstalled. */
    public string|array $postPackageUninstall = [];

    /** @var string|list<string> Scripts to run before the autoloader is dumped. */
    public string|array $preAutoloadDump = [];

    /** @var string|list<string> Scripts to run after the autoloader is dumped. */
    public string|array $postAutoloadDump = [];

    /** @var string|list<string> Scripts to run after the root package is installed. */
    public string|array $postRootPackageInstall = [];

    /** @var string|list<string> Scripts to run after the create-project command. */
    public string|array $postCreateProjectCmd = [];

    /** @var array<string, string> Descriptions for custom script commands. */
    public array $descriptions = [];

    /** @var array<string, list<string>> Aliases for custom script commands. */
    public array $aliases = [];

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
        if ($this->preInstallCmd !== []) {
            $result['pre-install-cmd'] = $this->preInstallCmd;
        }
        if ($this->postInstallCmd !== []) {
            $result['post-install-cmd'] = $this->postInstallCmd;
        }
        if ($this->preUpdateCmd !== []) {
            $result['pre-update-cmd'] = $this->preUpdateCmd;
        }
        if ($this->postUpdateCmd !== []) {
            $result['post-update-cmd'] = $this->postUpdateCmd;
        }
        if ($this->preStatusCmd !== []) {
            $result['pre-status-cmd'] = $this->preStatusCmd;
        }
        if ($this->postStatusCmd !== []) {
            $result['post-status-cmd'] = $this->postStatusCmd;
        }
        if ($this->prePackageInstall !== []) {
            $result['pre-package-install'] = $this->prePackageInstall;
        }
        if ($this->postPackageInstall !== []) {
            $result['post-package-install'] = $this->postPackageInstall;
        }
        if ($this->prePackageUpdate !== []) {
            $result['pre-package-update'] = $this->prePackageUpdate;
        }
        if ($this->postPackageUpdate !== []) {
            $result['post-package-update'] = $this->postPackageUpdate;
        }
        if ($this->prePackageUninstall !== []) {
            $result['pre-package-uninstall'] = $this->prePackageUninstall;
        }
        if ($this->postPackageUninstall !== []) {
            $result['post-package-uninstall'] = $this->postPackageUninstall;
        }
        if ($this->preAutoloadDump !== []) {
            $result['pre-autoload-dump'] = $this->preAutoloadDump;
        }
        if ($this->postAutoloadDump !== []) {
            $result['post-autoload-dump'] = $this->postAutoloadDump;
        }
        if ($this->postRootPackageInstall !== []) {
            $result['post-root-package-install'] = $this->postRootPackageInstall;
        }
        if ($this->postCreateProjectCmd !== []) {
            $result['post-create-project-cmd'] = $this->postCreateProjectCmd;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
