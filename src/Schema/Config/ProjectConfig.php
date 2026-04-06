<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Config;

use JsonSerializable;
use Manychois\Composery\Schema\Enum\BinCompat;
use Manychois\Composery\Schema\Enum\BumpAfterUpdate;
use Manychois\Composery\Schema\Enum\GitlabProtocol;
use Manychois\Composery\Schema\Enum\PlatformCheck;
use Manychois\Composery\Schema\JsonParser;
use Override;

/**
 * Represents the config section of composer.json.
 *
 * @phpstan-type AllowPlugins bool|array<string, bool>
 * @phpstan-type PreferredInstall string|array<string, string>
 * @phpstan-type StoreAuths string|bool
 * @phpstan-type DiscardChanges string|bool
 * @phpstan-type CacheFilesMaxsize string|int
 */
final class ProjectConfig implements JsonSerializable
{
    /**
     * Parses a decoded JSON object into a new instance.
     *
     * @param array<mixed, mixed> $json
     */
    public static function parse(array $json): self
    {
        $self = new self();

        $self->platform = self::parsePlatform($json['platform'] ?? null);
        $self->allowPlugins = self::parseAllowPlugins($json['allow-plugins'] ?? true);
        $self->processTimeout = JsonParser::optionalInt($json['process-timeout'] ?? null);
        $self->useIncludePath = JsonParser::optionalBool($json['use-include-path'] ?? null);
        $self->useParentDir = self::parseStringOrBool($json['use-parent-dir'] ?? null);
        $self->preferredInstall = self::parsePreferredInstall($json['preferred-install'] ?? null);

        $audit = $json['audit'] ?? null;
        if (\is_array($audit)) {
            $self->audit = AuditConfig::parse($audit);
        }

        $filter = $json['filter'] ?? null;
        if (\is_bool($filter)) {
            $self->filter = $filter;
        } elseif (\is_array($filter)) {
            $self->filter = FilterConfig::parse($filter);
        }

        $self->notifyOnInstall = JsonParser::optionalBool($json['notify-on-install'] ?? null);
        $self->sourceFallback = JsonParser::optionalBool($json['source-fallback'] ?? null);
        $self->githubProtocols = JsonParser::stringList($json['github-protocols'] ?? null);
        $self->githubOauth = JsonParser::stringMap($json['github-oauth'] ?? null);

        $self->gitlabOauth = self::parseGitlabOauth($json['gitlab-oauth'] ?? null);
        $self->gitlabToken = self::parseGitlabToken($json['gitlab-token'] ?? null);

        $gitlabProtocol = $json['gitlab-protocol'] ?? null;
        if (\is_string($gitlabProtocol)) {
            $self->gitlabProtocol = GitlabProtocol::from($gitlabProtocol);
        }

        $self->bearer = JsonParser::stringMap($json['bearer'] ?? null);
        $self->customHeaders = self::parseCustomHeaders($json['custom-headers'] ?? null);
        $self->forgejoToken = self::parseForgejoToken($json['forgejo-token'] ?? null);
        $self->disableTls = JsonParser::optionalBool($json['disable-tls'] ?? null);
        $self->secureHttp = JsonParser::optionalBool($json['secure-http'] ?? null);
        $self->secureSvnDomains = JsonParser::stringList($json['secure-svn-domains'] ?? null);
        $self->cafile = JsonParser::optionalString($json['cafile'] ?? null);
        $self->capath = JsonParser::optionalString($json['capath'] ?? null);
        $self->httpBasic = self::parseHttpBasic($json['http-basic'] ?? null);
        $self->clientCertificate = self::parseClientCertificate($json['client-certificate'] ?? null);
        $self->storeAuths = self::parseStringOrBool($json['store-auths'] ?? null);
        $self->vendorDir = JsonParser::optionalString($json['vendor-dir'] ?? null);
        $self->binDir = JsonParser::optionalString($json['bin-dir'] ?? null);
        $self->dataDir = JsonParser::optionalString($json['data-dir'] ?? null);
        $self->cacheDir = JsonParser::optionalString($json['cache-dir'] ?? null);
        $self->cacheFilesDir = JsonParser::optionalString($json['cache-files-dir'] ?? null);
        $self->cacheRepoDir = JsonParser::optionalString($json['cache-repo-dir'] ?? null);
        $self->cacheVcsDir = JsonParser::optionalString($json['cache-vcs-dir'] ?? null);
        $self->cacheTtl = JsonParser::optionalInt($json['cache-ttl'] ?? null);
        $self->cacheFilesTtl = JsonParser::optionalInt($json['cache-files-ttl'] ?? null);
        $self->cacheFilesMaxsize = self::parseStringOrInt($json['cache-files-maxsize'] ?? null);
        $self->cacheReadOnly = JsonParser::optionalBool($json['cache-read-only'] ?? null);

        $binCompat = $json['bin-compat'] ?? null;
        if (\is_string($binCompat)) {
            $self->binCompat = BinCompat::from($binCompat);
        }

        $self->discardChanges = self::parseStringOrBool($json['discard-changes'] ?? null);
        $self->autoloaderSuffix = JsonParser::optionalString($json['autoloader-suffix'] ?? null);
        $self->optimizeAutoloader = JsonParser::optionalBool($json['optimize-autoloader'] ?? null);
        $self->prependAutoloader = JsonParser::optionalBool($json['prepend-autoloader'] ?? null);
        $self->classmapAuthoritative = JsonParser::optionalBool($json['classmap-authoritative'] ?? null);
        $self->apcuAutoloader = JsonParser::optionalBool($json['apcu-autoloader'] ?? null);
        $self->githubDomains = JsonParser::stringList($json['github-domains'] ?? null);
        $self->githubExposeHostname = JsonParser::optionalBool($json['github-expose-hostname'] ?? null);
        $self->gitlabDomains = JsonParser::stringList($json['gitlab-domains'] ?? null);
        $self->forgejoDomains = JsonParser::stringList($json['forgejo-domains'] ?? null);
        $self->bitbucketOauth = self::parseBitbucketOauth($json['bitbucket-oauth'] ?? null);
        $self->useGithubApi = JsonParser::optionalBool($json['use-github-api'] ?? null);
        $self->archiveFormat = JsonParser::optionalString($json['archive-format'] ?? null);
        $self->archiveDir = JsonParser::optionalString($json['archive-dir'] ?? null);
        $self->htaccessProtect = JsonParser::optionalBool($json['htaccess-protect'] ?? null);
        $self->sortPackages = JsonParser::optionalBool($json['sort-packages'] ?? null);
        $self->lock = JsonParser::optionalBool($json['lock'] ?? null);
        $self->platformCheck = self::parsePlatformCheck($json['platform-check'] ?? null);
        $self->bumpAfterUpdate = self::parseBumpAfterUpdate($json['bump-after-update'] ?? null);
        $self->allowMissingRequirements = JsonParser::optionalBool($json['allow-missing-requirements'] ?? null);
        $self->updateWithMinimalChanges = JsonParser::optionalBool($json['update-with-minimal-changes'] ?? null);

        return $self;
    }

    /**
     * Parses the platform configuration.
     *
     * @return array<string, string|bool>
     */
    private static function parsePlatform(mixed $v): array
    {
        if (!\is_array($v)) {
            return [];
        }
        $result = [];
        foreach ($v as $k => $val) {
            if (\is_string($k) && (\is_string($val) || \is_bool($val))) {
                $result[$k] = $val;
            }
        }
        return $result;
    }

    /**
     * Parses the allow-plugins configuration.
     *
     * @return bool|array<string, bool>
     */
    private static function parseAllowPlugins(mixed $v): bool|array
    {
        if (\is_bool($v)) {
            return $v;
        }
        if (!\is_array($v)) {
            return true;
        }
        $result = [];
        foreach ($v as $k => $val) {
            if (\is_string($k) && \is_bool($val)) {
                $result[$k] = $val;
            }
        }
        return $result;
    }

    /**
     * Parses the preferred-install configuration.
     *
     * @return string|array<string, string>
     */
    private static function parsePreferredInstall(mixed $v): string|array
    {
        if (\is_string($v)) {
            return $v;
        }
        return JsonParser::stringMap($v);
    }

    /**
     * Parses a value that can be a string, bool, or null.
     */
    private static function parseStringOrBool(mixed $v): string|bool|null
    {
        if (\is_string($v)) {
            return $v;
        }
        if (\is_bool($v)) {
            return $v;
        }
        return null;
    }

    /**
     * Parses a value that can be a string, int, or null.
     */
    private static function parseStringOrInt(mixed $v): string|int|null
    {
        if (\is_string($v)) {
            return $v;
        }
        if (\is_int($v)) {
            return $v;
        }
        return null;
    }

    /**
     * Parses gitlab-oauth entries.
     *
     * @return array<string, string|GitlabOauthToken>
     */
    private static function parseGitlabOauth(mixed $v): array
    {
        if (!\is_array($v)) {
            return [];
        }
        $result = [];
        foreach ($v as $domain => $value) {
            if (!\is_string($domain)) {
                continue;
            }
            if (\is_string($value)) {
                $result[$domain] = $value;
            } elseif (\is_array($value)) {
                $result[$domain] = GitlabOauthToken::parse($value);
            }
        }
        return $result;
    }

    /**
     * Parses gitlab-token entries.
     *
     * @return array<string, string|GitlabAccessToken>
     */
    private static function parseGitlabToken(mixed $v): array
    {
        if (!\is_array($v)) {
            return [];
        }
        $result = [];
        foreach ($v as $domain => $value) {
            if (!\is_string($domain)) {
                continue;
            }
            if (\is_string($value)) {
                $result[$domain] = $value;
            } elseif (\is_array($value)) {
                $result[$domain] = GitlabAccessToken::parse($value);
            }
        }
        return $result;
    }

    /**
     * Parses custom-headers entries.
     *
     * @return array<string, list<string>>
     */
    private static function parseCustomHeaders(mixed $v): array
    {
        if (!\is_array($v)) {
            return [];
        }
        $result = [];
        foreach ($v as $domain => $headers) {
            if (\is_string($domain) && \is_array($headers)) {
                $result[$domain] = \array_values(\array_filter($headers, \is_string(...)));
            }
        }
        return $result;
    }

    /**
     * Parses forgejo-token entries.
     *
     * @return array<string, ForgejoToken>
     */
    private static function parseForgejoToken(mixed $v): array
    {
        if (!\is_array($v)) {
            return [];
        }
        $result = [];
        foreach ($v as $domain => $value) {
            if (\is_string($domain) && \is_array($value)) {
                $result[$domain] = ForgejoToken::parse($value);
            }
        }
        return $result;
    }

    /**
     * Parses http-basic entries.
     *
     * @return array<string, HttpBasicAuth>
     */
    private static function parseHttpBasic(mixed $v): array
    {
        if (!\is_array($v)) {
            return [];
        }
        $result = [];
        foreach ($v as $domain => $value) {
            if (\is_string($domain) && \is_array($value)) {
                $result[$domain] = HttpBasicAuth::parse($value);
            }
        }
        return $result;
    }

    /**
     * Parses client-certificate entries.
     *
     * @return array<string, ClientCertificate>
     */
    private static function parseClientCertificate(mixed $v): array
    {
        if (!\is_array($v)) {
            return [];
        }
        $result = [];
        foreach ($v as $domain => $value) {
            if (\is_string($domain) && \is_array($value)) {
                $result[$domain] = ClientCertificate::parse($value);
            }
        }
        return $result;
    }

    /**
     * Parses bitbucket-oauth entries.
     *
     * @return array<string, BitbucketOauth>
     */
    private static function parseBitbucketOauth(mixed $v): array
    {
        if (!\is_array($v)) {
            return [];
        }
        $result = [];
        foreach ($v as $domain => $value) {
            if (\is_string($domain) && \is_array($value)) {
                $result[$domain] = BitbucketOauth::parse($value);
            }
        }
        return $result;
    }

    /**
     * Parses the platform-check configuration.
     */
    private static function parsePlatformCheck(mixed $v): ?PlatformCheck
    {
        if ($v === true) {
            return PlatformCheck::Enabled;
        }
        if ($v === false) {
            return PlatformCheck::Disabled;
        }
        if (\is_string($v)) {
            return PlatformCheck::from($v);
        }
        return null;
    }

    /**
     * Parses the bump-after-update configuration.
     */
    private static function parseBumpAfterUpdate(mixed $v): ?BumpAfterUpdate
    {
        if ($v === true) {
            return BumpAfterUpdate::Enabled;
        }
        if ($v === false) {
            return BumpAfterUpdate::Disabled;
        }
        if (\is_string($v)) {
            return BumpAfterUpdate::from($v);
        }
        return null;
    }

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

        if ($this->platform !== []) {
            $result['platform'] = $this->platform;
        }
        if ($this->allowPlugins !== true) {
            $result['allow-plugins'] = $this->allowPlugins;
        }
        if ($this->processTimeout !== null) {
            $result['process-timeout'] = $this->processTimeout;
        }
        if ($this->useIncludePath !== null) {
            $result['use-include-path'] = $this->useIncludePath;
        }
        if ($this->useParentDir !== null) {
            $result['use-parent-dir'] = $this->useParentDir;
        }
        if ($this->preferredInstall !== []) {
            $result['preferred-install'] = $this->preferredInstall;
        }
        if ($this->audit !== null) {
            $result['audit'] = $this->audit;
        }
        if ($this->filter !== null) {
            $result['filter'] = $this->filter;
        }
        if ($this->notifyOnInstall !== null) {
            $result['notify-on-install'] = $this->notifyOnInstall;
        }
        if ($this->sourceFallback !== null) {
            $result['source-fallback'] = $this->sourceFallback;
        }
        if ($this->githubProtocols !== []) {
            $result['github-protocols'] = $this->githubProtocols;
        }
        if ($this->githubOauth !== []) {
            $result['github-oauth'] = $this->githubOauth;
        }
        if ($this->gitlabOauth !== []) {
            $result['gitlab-oauth'] = $this->gitlabOauth;
        }
        if ($this->gitlabToken !== []) {
            $result['gitlab-token'] = $this->gitlabToken;
        }
        if ($this->gitlabProtocol !== null) {
            $result['gitlab-protocol'] = $this->gitlabProtocol->value;
        }
        if ($this->bearer !== []) {
            $result['bearer'] = $this->bearer;
        }
        if ($this->customHeaders !== []) {
            $result['custom-headers'] = $this->customHeaders;
        }
        if ($this->forgejoToken !== []) {
            $result['forgejo-token'] = $this->forgejoToken;
        }
        if ($this->disableTls !== null) {
            $result['disable-tls'] = $this->disableTls;
        }
        if ($this->secureHttp !== null) {
            $result['secure-http'] = $this->secureHttp;
        }
        if ($this->secureSvnDomains !== []) {
            $result['secure-svn-domains'] = $this->secureSvnDomains;
        }
        if ($this->cafile !== null) {
            $result['cafile'] = $this->cafile;
        }
        if ($this->capath !== null) {
            $result['capath'] = $this->capath;
        }
        if ($this->httpBasic !== []) {
            $result['http-basic'] = $this->httpBasic;
        }
        if ($this->clientCertificate !== []) {
            $result['client-certificate'] = $this->clientCertificate;
        }
        if ($this->storeAuths !== null) {
            $result['store-auths'] = $this->storeAuths;
        }
        if ($this->vendorDir !== null) {
            $result['vendor-dir'] = $this->vendorDir;
        }
        if ($this->binDir !== null) {
            $result['bin-dir'] = $this->binDir;
        }
        if ($this->dataDir !== null) {
            $result['data-dir'] = $this->dataDir;
        }
        if ($this->cacheDir !== null) {
            $result['cache-dir'] = $this->cacheDir;
        }
        if ($this->cacheFilesDir !== null) {
            $result['cache-files-dir'] = $this->cacheFilesDir;
        }
        if ($this->cacheRepoDir !== null) {
            $result['cache-repo-dir'] = $this->cacheRepoDir;
        }
        if ($this->cacheVcsDir !== null) {
            $result['cache-vcs-dir'] = $this->cacheVcsDir;
        }
        if ($this->cacheTtl !== null) {
            $result['cache-ttl'] = $this->cacheTtl;
        }
        if ($this->cacheFilesTtl !== null) {
            $result['cache-files-ttl'] = $this->cacheFilesTtl;
        }
        if ($this->cacheFilesMaxsize !== null) {
            $result['cache-files-maxsize'] = $this->cacheFilesMaxsize;
        }
        if ($this->cacheReadOnly !== null) {
            $result['cache-read-only'] = $this->cacheReadOnly;
        }
        if ($this->binCompat !== null) {
            $result['bin-compat'] = $this->binCompat->value;
        }
        if ($this->discardChanges !== null) {
            $result['discard-changes'] = $this->discardChanges;
        }
        if ($this->autoloaderSuffix !== null) {
            $result['autoloader-suffix'] = $this->autoloaderSuffix;
        }
        if ($this->optimizeAutoloader !== null) {
            $result['optimize-autoloader'] = $this->optimizeAutoloader;
        }
        if ($this->prependAutoloader !== null) {
            $result['prepend-autoloader'] = $this->prependAutoloader;
        }
        if ($this->classmapAuthoritative !== null) {
            $result['classmap-authoritative'] = $this->classmapAuthoritative;
        }
        if ($this->apcuAutoloader !== null) {
            $result['apcu-autoloader'] = $this->apcuAutoloader;
        }
        if ($this->githubDomains !== []) {
            $result['github-domains'] = $this->githubDomains;
        }
        if ($this->githubExposeHostname !== null) {
            $result['github-expose-hostname'] = $this->githubExposeHostname;
        }
        if ($this->gitlabDomains !== []) {
            $result['gitlab-domains'] = $this->gitlabDomains;
        }
        if ($this->forgejoDomains !== []) {
            $result['forgejo-domains'] = $this->forgejoDomains;
        }
        if ($this->bitbucketOauth !== []) {
            $result['bitbucket-oauth'] = $this->bitbucketOauth;
        }
        if ($this->useGithubApi !== null) {
            $result['use-github-api'] = $this->useGithubApi;
        }
        if ($this->archiveFormat !== null) {
            $result['archive-format'] = $this->archiveFormat;
        }
        if ($this->archiveDir !== null) {
            $result['archive-dir'] = $this->archiveDir;
        }
        if ($this->htaccessProtect !== null) {
            $result['htaccess-protect'] = $this->htaccessProtect;
        }
        if ($this->sortPackages !== null) {
            $result['sort-packages'] = $this->sortPackages;
        }
        if ($this->lock !== null) {
            $result['lock'] = $this->lock;
        }
        if ($this->platformCheck !== null) {
            $result['platform-check'] = match ($this->platformCheck) {
                PlatformCheck::Enabled => true,
                PlatformCheck::Disabled => false,
                default => $this->platformCheck->value,
            };
        }
        if ($this->bumpAfterUpdate !== null) {
            $result['bump-after-update'] = match ($this->bumpAfterUpdate) {
                BumpAfterUpdate::Enabled => true,
                BumpAfterUpdate::Disabled => false,
                default => $this->bumpAfterUpdate->value,
            };
        }
        if ($this->allowMissingRequirements !== null) {
            $result['allow-missing-requirements'] = $this->allowMissingRequirements;
        }
        if ($this->updateWithMinimalChanges !== null) {
            $result['update-with-minimal-changes'] = $this->updateWithMinimalChanges;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
