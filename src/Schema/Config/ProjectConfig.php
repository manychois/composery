<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Config;

use Manychois\Composery\Schema\Enum\BinCompat;
use Manychois\Composery\Schema\Enum\BumpAfterUpdate;
use Manychois\Composery\Schema\Enum\GitlabProtocol;
use Manychois\Composery\Schema\Enum\PlatformCheck;

/**
 * Represents the config section of composer.json.
 *
 * @phpstan-type AllowPlugins bool|array<string, bool>
 * @phpstan-type PreferredInstall string|array<string, string>
 * @phpstan-type StoreAuths string|bool
 * @phpstan-type DiscardChanges string|bool
 * @phpstan-type CacheFilesMaxsize string|int
 */
final class ProjectConfig
{
    /** @var array<string, string|bool> Platform package overrides. */
    public array $platform = [];

    /** @var bool|array<string, bool> Controls which plugins are allowed to execute. */
    public bool|array $allowPlugins = true;

    /** Timeout in seconds for process execution. */
    public ?int $processTimeout = null;

    /** Whether to use the PHP include path for autoloading. */
    public ?bool $useIncludePath = null;

    /** @var string|bool|null Whether to use the parent directory for Composer operations. */
    public string|bool|null $useParentDir = null;

    /** @var string|array<string, string> Preferred installation method (dist or source). */
    public string|array $preferredInstall = [];

    /** Audit configuration. */
    public ?AuditConfig $audit = null;

    /** @var bool|FilterConfig|null Filter configuration. */
    public bool|FilterConfig|null $filter = null;

    /** Whether to notify on package install. */
    public ?bool $notifyOnInstall = null;

    /** Whether to use source as fallback. */
    public ?bool $sourceFallback = null;

    /** @var list<string> Protocols to use for GitHub repositories. */
    public array $githubProtocols = [];

    /** @var array<string, string> GitHub OAuth tokens per domain. */
    public array $githubOauth = [];

    /**
     * @var array<string, string|GitlabOauthToken>
     * GitLab OAuth tokens per domain.
     */
    public array $gitlabOauth = [];

    /**
     * @var array<string, string|GitlabAccessToken>
     * GitLab tokens per domain.
     */
    public array $gitlabToken = [];

    /** Default protocol for GitLab repositories. */
    public ?GitlabProtocol $gitlabProtocol = null;

    /** @var array<string, string> Bearer tokens per domain. */
    public array $bearer = [];

    /** @var array<string, list<string>> Custom HTTP headers per domain. */
    public array $customHeaders = [];

    /** @var array<string, ForgejoToken> Forgejo tokens per domain. */
    public array $forgejoToken = [];

    /** Whether to disable TLS. */
    public ?bool $disableTls = null;

    /** Whether to enforce HTTPS. */
    public ?bool $secureHttp = null;

    /** @var list<string> Domains that should use secure SVN. */
    public array $secureSvnDomains = [];

    /** Path to the CA file. */
    public ?string $cafile = null;

    /** Path to the CA directory. */
    public ?string $capath = null;

    /** @var array<string, HttpBasicAuth> HTTP basic auth per domain. */
    public array $httpBasic = [];

    /** @var array<string, ClientCertificate> Client certificates per domain. */
    public array $clientCertificate = [];

    /** @var string|bool|null Whether to store authentication credentials. */
    public string|bool|null $storeAuths = null;

    /** Directory for vendor packages. */
    public ?string $vendorDir = null;

    /** Directory for binaries. */
    public ?string $binDir = null;

    /** Directory for Composer data. */
    public ?string $dataDir = null;

    /** Directory for Composer cache. */
    public ?string $cacheDir = null;

    /** Directory for cached package files. */
    public ?string $cacheFilesDir = null;

    /** Directory for cached repository metadata. */
    public ?string $cacheRepoDir = null;

    /** Directory for cached VCS clones. */
    public ?string $cacheVcsDir = null;

    /** Cache TTL in seconds. */
    public ?int $cacheTtl = null;

    /** Cache files TTL in seconds. */
    public ?int $cacheFilesTtl = null;

    /** @var string|int|null Maximum size of cached files. */
    public string|int|null $cacheFilesMaxsize = null;

    /** Whether the cache is read-only. */
    public ?bool $cacheReadOnly = null;

    /** Binary compatibility mode. */
    public ?BinCompat $binCompat = null;

    /** @var string|bool|null How to handle local changes when updating. */
    public string|bool|null $discardChanges = null;

    /** Suffix for the autoloader class name. */
    public ?string $autoloaderSuffix = null;

    /** Whether to optimize the autoloader. */
    public ?bool $optimizeAutoloader = null;

    /** Whether to prepend the autoloader. */
    public ?bool $prependAutoloader = null;

    /** Whether the classmap is authoritative. */
    public ?bool $classmapAuthoritative = null;

    /** Whether to use APCu for autoloading. */
    public ?bool $apcuAutoloader = null;

    /** @var list<string> GitHub domain names. */
    public array $githubDomains = [];

    /** Whether to expose the hostname to GitHub. */
    public ?bool $githubExposeHostname = null;

    /** @var list<string> GitLab domain names. */
    public array $gitlabDomains = [];

    /** @var list<string> Forgejo domain names. */
    public array $forgejoDomains = [];

    /** @var array<string, BitbucketOauth> Bitbucket OAuth credentials per domain. */
    public array $bitbucketOauth = [];

    /** Whether to use the GitHub API. */
    public ?bool $useGithubApi = null;

    /** Default archive format. */
    public ?string $archiveFormat = null;

    /** Directory for archives. */
    public ?string $archiveDir = null;

    /** Whether to create .htaccess files. */
    public ?bool $htaccessProtect = null;

    /** Whether to sort packages when adding. */
    public ?bool $sortPackages = null;

    /** Whether to generate a lock file. */
    public ?bool $lock = null;

    /** Platform requirements check mode. */
    public ?PlatformCheck $platformCheck = null;

    /** Whether to bump version constraints after update. */
    public ?BumpAfterUpdate $bumpAfterUpdate = null;

    /** Whether to allow missing requirements. */
    public ?bool $allowMissingRequirements = null;

    /** Whether to prefer minimal dependency changes during update. */
    public ?bool $updateWithMinimalChanges = null;
}
