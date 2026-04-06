<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

/**
 * Represents script listeners that will be executed before/after certain Composer events.
 */
final class Scripts
{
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
}
