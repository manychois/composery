<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Repository;

/**
 * Represents a VCS-type repository.
 */
final class VcsRepository
{
    /** The VCS type (vcs, github, git, gitlab, bitbucket, git-bitbucket, hg, fossil, perforce, svn, forgejo). */
    public string $type = '';

    /** The repository URL. */
    public string $url = '';

    /** Optional name for the repository. */
    public ?string $name = null;

    /** Whether this repository is canonical. */
    public ?bool $canonical = null;

    /** @var list<string> Package name patterns this repository is limited to. */
    public array $only = [];

    /** @var list<string> Package name patterns to exclude from this repository. */
    public array $exclude = [];

    /** Whether to disable the API for this repository. */
    public ?bool $noApi = null;

    /** Whether to enforce HTTPS. */
    public ?bool $secureHttp = null;

    /** Whether to cache SVN credentials. */
    public ?bool $svnCacheCredentials = null;

    /** SVN trunk path. */
    public ?string $trunkPath = null;

    /** SVN branches path. */
    public ?string $branchesPath = null;

    /** SVN tags path. */
    public ?string $tagsPath = null;

    /** Perforce package path. */
    public ?string $packagePath = null;

    /** Perforce depot. */
    public ?string $depot = null;

    /** Perforce branch. */
    public ?string $branch = null;

    /** Perforce unique client name. */
    public ?string $uniquePerforceClientName = null;

    /** Perforce user. */
    public ?string $p4user = null;

    /** Perforce password. */
    public ?string $p4password = null;
}
