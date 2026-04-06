# PHP Coding Conventions

Full reference: `documentation/internal/php-coding-standard.md`

## File Structure

```php
<?php
declare(strict_types=1);

namespace Vendor\Project\Xxx;

use Vendor\Project\Yyy\YyyInterface as IYyy;
```

## Naming

- Interfaces: `XxxInterface`, aliased as `IXxx` via `use ... as IXxx;`
- Methods/Properties: camelCase
- Constants: UPPER_SNAKE_CASE

## Import Rules

- Remove unused imports
- Alias interfaces with `Interface` suffix: `use FooInterface as IFoo;`
- Global PHP constants: leading backslash (`\PHP_EOL`) instead of `use const`

## Class Code Structure Order

1. `extends` then `implements` (alphabetical)
2. Constants, Properties, Constructor
3. Methods organized into `#region implements IXxx` / `#endregion` blocks
4. Methods outside regions placed first; then `#region` blocks in declaration order
5. Within each region: static before instance, final before non-final, visibility order (public > protected > private), then alphabetical
6. Property hooks implementing interface members go at the top of their region, before methods

## DocBlocks

- Required on all classes/interfaces and public/protected methods
- Method descriptions: simple present tense verb ending with "s", ending with a period
- One empty line between different annotation types (`@param` vs `@return`)
- Single spaces between tag parts — no column-alignment padding
- Use `@phpstan-` prefixed tags for precision types (e.g. `@phpstan-param callable(T,non-negative-int):bool $predicate`)
- Plain types in `@param`/`@return` for readability; `@phpstan-param`/`@phpstan-return` for exactness

## Override Attribute

- Use `#[Override]` on all interface method implementations
- `@inheritDoc` is optional alongside `#[Override]`; omit it or write a full replacement docblock

## Region Comments

```php
#region implements ISequence

#[Override]
public function first(): mixed { }

#endregion implements ISequence
```

## Quality Gates

Run before completing any task:
1. `composer phpcbf` — auto-fix style
2. `composer phpcs` — verify PSR-12
3. `composer phpstan` — type safety
4. `composer test` — all tests pass

---

# Implementation Plan: PHP Composer Wrapper Library

## Overview

A strongly-typed PHP library providing a low-level API equivalent to the Composer CLI.
Each Composer command maps to a corresponding method on the main `Composer` class.
The library guarantees non-interactive execution and supports both blocking and streaming output modes.

---

## Goals

- One method per Composer command, with a consistent signature
- All flags expressed via strongly-typed options objects (`XxxOptions`)
- Package arguments separated from option flags where applicable
- `--no-interaction` guaranteed by the runner — never a caller concern
- Blocking and streaming variants for every command
- PHPStan level-max compliant throughout
- No Composer PHP API usage — shell out via `proc_open()` only

## Non-Goals

- Manifest management (`composer.json` read/write)
- Package ownership tracking (CMS layer responsibility)
- Queue dispatch or async orchestration
- Opcache invalidation
- HTTP endpoints or admin UI

---

## Package Structure

```
src/
  Composer.php                        # Main entry point, implements ComposerInterface

  Contract/
    ComposerInterface.php             # Full command interface
    OptionsInterface.php              # toArgs(): list<string>

  Command/
    Options/
      AbstractGlobalOption.php        # Global flags shared by all commands
      InstallOptions.php
      UpdateOptions.php
      RequireOptions.php
      RemoveOptions.php
      DumpAutoloadOptions.php
      ValidateOptions.php
      ShowOptions.php
      OutdatedOptions.php
      CheckPlatformReqsOptions.php
    Enum/
      PreferMode.php                  # Dist | Source | None
      ListFormat.php                  # Text | Json

  Runner/
    ComposerRunner.php                # proc_open() execution, stream_select() loop
    ComposerResult.php                # exitCode, output, duration
    OutputLine.php                    # content, source, timestamp
    OutputSource.php (enum)           # Stdout | Stderr
    BinaryLocator.php                 # Resolves composer binary path

  Environment/
    ComposerEnvironment.php           # COMPOSER_HOME, memory_limit, PATH, working dir

  Exception/
    ComposerNotFoundException.php
    ComposerRunFailedException.php

tests/
  Unit/
    Command/Options/
      GlobalOptionTest.php            # Global flag coverage
      InstallOptionsTest.php          # toArgs() correctness per options class
      ...                             # One test class per options class
    Contract/
      OptionsInterfaceTest.php
    Runner/
      BinaryLocatorTest.php
      ComposerResultTest.php
      NoSystemPathBinaryLocator.php   # test double: BinaryLocator without PATH lookup
    Schema/
      JsonParserTest.php
      ...                             # parse / jsonSerialize round-trips for schema types
  Integration/
    ComposerRunnerTest.php            # Requires composer in PATH

phpstan.neon
phpcs.xml
composer.json
```

---

## Phase 1 — Skeleton & Tooling

**Deliverables:** Runnable project with no implementation yet, all tooling configured.

- [x] `composer.json` — require `php: >=8.5`, dev-require PHPStan, PHPCS, PHPUnit
- [x] `phpstan.dist.neon` — level max, strict rules (via extension-installer), no baseline
- [x] `phpcs.xml` — PSR-12 base with Slevomat rules
- [x] `phpunit.xml` — unit and integration test suites separated
- [x] GitHub Actions CI — lint, static analysis, unit tests on push
- [x] Stub `ComposerInterface` with all method signatures (no bodies)
- [x] Stub `OptionsInterface`

---

## Phase 2 — Options Classes

**Deliverables:** All options classes fully implemented and statically verified.

Each command options class is `final`, extends `AbstractGlobalOption`, and overrides `toArgs()` to prepend command-specific flags before calling `parent::toArgs()`. No class has a `--no-interaction` flag — that is the runner's concern.

### `AbstractGlobalOption`

Abstract base class implementing `OptionsInterface`. Provides global flags available to all Composer commands:

| Property | Flag | Notes |
|---|---|---|
| `help` | `--help` | (`-h`) |
| `noCache` | `--no-cache` | |
| `noPlugins` | `--no-plugins` | |
| `noScripts` | `--no-scripts` | |
| `profile` | `--profile` | |
| `quiet` | `--quiet` | (`-q`) |
| `verbose` | `--verbose` | (`-v`) |
| `version` | `--version` | (`-V`) |
| `workingDir` | `--working-dir=` | (`-d`), `?string`, quoted with escaped `"` and `\` |

Global options excluded (handled elsewhere):
- `--no-interaction` and `--no-ansi` — injected by the runner.
- `--ansi` — conflicts with the runner's `--no-ansi` policy.

### Enums

```php
enum PreferMode: string
{
    case Dist   = '--prefer-dist';
    case Source = '--prefer-source';
    case None   = '';
}

enum ListFormat: string
{
    case Text = 'text';
    case Json = 'json';
}
```

### Commands and their options

| Class | Command-specific flags |
|---|---|
| `InstallOptions` | `noDev`, `noAutoloader`, `noProgress`, `optimizeAutoloader`, `classmapAuthoritative`, `ignorePlatformReqs`, `dryRun`, `prefer` |
| `UpdateOptions` | `noDev`, `lock`, `withDependencies`, `withAllDependencies`, `optimizeAutoloader`, `ignorePlatformReqs`, `dryRun`, `prefer` |
| `RequireOptions` | `dev`, `noUpdate`, `updateWithDependencies`, `ignorePlatformReqs`, `dryRun`, `prefer` |
| `RemoveOptions` | `dev`, `noUpdate`, `ignorePlatformReqs`, `dryRun` |
| `DumpAutoloadOptions` | `noDev`, `optimize`, `classmapAuthoritative` |
| `ValidateOptions` | `noCheckAll`, `noCheckLock`, `strict` |
| `ShowOptions` | `installedOnly`, `selfExclude`, `format` (`ListFormat`) |
| `OutdatedOptions` | `direct`, `strict`, `minorOnly`, `format` (`ListFormat`) |
| `CheckPlatformReqsOptions` | `noDev` |

- [x] Implement all options classes
- [x] Unit test every `toArgs()` — assert exact `list<string>` output for each flag combination
- [x] PHPStan passes at level max with no errors

---

## Phase 3 — Runner Infrastructure

**Deliverables:** `proc_open()`-based runner that streams output line by line.

### `OutputSource` enum

```php
enum OutputSource
{
    case Stdout;
    case Stderr;
}
```

### `OutputLine`

```php
final class OutputLine
{
    public function __construct(
        public readonly string       $content,
        public readonly OutputSource $source,
        public readonly float        $timestamp,
    ) {}
}
```

### `ComposerResult`

```php
final class ComposerResult
{
    public function __construct(
        private readonly int    $exitCode,
        private readonly string $output,
        private readonly float  $duration,
    ) {}

    public function successful(): bool  { return $this->exitCode === 0; }
    public function exitCode(): int     { return $this->exitCode; }
    public function output(): string    { return $this->output; }
    public function duration(): float   { return $this->duration; }
}
```

### `ComposerRunner` — core `proc_open()` loop

Responsibilities:

1. Assemble argv: `[binary, command, '--no-interaction', '--no-ansi', ...packages, ...options->toArgs()]`
2. Open process via `proc_open()` with pipes for stdin (closed immediately), stdout, stderr
3. Set both pipes non-blocking
4. Loop via `stream_select()` (50ms timeout) until both pipes reach EOF
5. Yield each line as an `OutputLine` (used by streaming variant)
6. Collect full output string in parallel (used by blocking variant via `getReturn()`)
7. Close pipes, call `proc_close()`, record duration
8. Return `ComposerResult` as the generator return value

### `BinaryLocator`

Resolution order:

1. Explicit path from `ComposerEnvironment` if set
2. `COMPOSER_HOME` environment variable
3. `which composer` / `where composer`
4. `composer.phar` in working directory

Throws `ComposerNotFoundException` if none found.

### `ComposerEnvironment`

```php
final class ComposerEnvironment
{
    public function __construct(
        public readonly string  $workingDir,
        public readonly string  $composerHome    = '/tmp/composer-home',
        public readonly string  $memoryLimit     = '512M',
        public readonly ?string $binaryPath      = null,
    ) {}

    /** @return array<string, string> */
    public function toEnv(): array { ... }
}
```

- [x] Implement `OutputSource`, `OutputLine`, `ComposerResult`
- [x] Implement `BinaryLocator` with full resolution chain
- [x] Implement `ComposerEnvironment`
- [x] Implement `ComposerRunner::stream()` — the central `proc_open()` generator
- [x] Unit test `BinaryLocator` resolution priority (`tests/Unit/Runner/BinaryLocatorTest.php`)
- [x] Unit test `ComposerResult` accessors (`tests/Unit/Runner/ComposerResultTest.php`)
- [x] Integration test `ComposerRunner` against a real Composer binary (`tests/Integration/ComposerRunnerTest.php`)

---

## Phase 4 — `Composer` Class

**Deliverables:** Full implementation of `ComposerInterface`.

### Method signature pattern

Every command follows one of three signatures:

```php
// No packages (install, dumpAutoload, validate, show, outdated, check)
public function install(InstallOptions $options = new InstallOptions()): ComposerResult;
public function installStreaming(InstallOptions $options = new InstallOptions()): \Generator;

// Optional packages (update)
/** @param list<non-empty-string> $packages */
public function update(array $packages = [], UpdateOptions $options = new UpdateOptions()): ComposerResult;
/** @param list<non-empty-string> $packages */
public function updateStreaming(array $packages = [], UpdateOptions $options = new UpdateOptions()): \Generator;

// Required packages (require, remove)
/** @param non-empty-list<non-empty-string> $packages */
public function require(array $packages, RequireOptions $options = new RequireOptions()): ComposerResult;
/** @param non-empty-list<non-empty-string> $packages */
public function requireStreaming(array $packages, RequireOptions $options = new RequireOptions()): \Generator;
```

### Generator return type annotation (PHPStan)

```php
/** @return \Generator<int, OutputLine, null, ComposerResult> */
```

### Internal delegation

Both blocking and streaming variants call the same `ComposerRunner::stream()` generator:

```php
public function install(InstallOptions $options = new InstallOptions()): ComposerResult
{
    $gen = $this->runner->stream('install', [], $options);
    foreach ($gen as $_) {}          // drain silently
    return $gen->getReturn();
}

public function installStreaming(InstallOptions $options = new InstallOptions()): \Generator
{
    return $this->runner->stream('install', [], $options);
}
```

- [ ] Implement all blocking methods
- [ ] Implement all streaming methods
- [ ] Integration tests against real Composer binary (separate test suite, optional CI gate)
- [ ] PHPStan level max — zero errors, zero suppressions

---

## Phase 5 — Polish & Release Prep

- [ ] `README.md` — installation, quick-start, full API reference, streaming example
- [ ] `CHANGELOG.md`
- [ ] License file
- [ ] Submit to Packagist
- [ ] Tag `v0.1.0`

---

## Key Design Decisions (settled)

| Decision | Resolution |
|---|---|
| `--no-interaction` placement | Runner only — never an option property |
| `--no-ansi` | Runner only — captured output should never contain escape codes |
| Packages vs options | Separate parameters; packages first, options second with default |
| `non-empty-list` for required packages | PHPStan enforces non-empty at call site for `require`/`remove` |
| Streaming mechanism | Generator with `ComposerResult` as return value via `getReturn()` |
| Blocking implementation | Drains the same generator silently |
| Global options | `AbstractGlobalOption` base class; child calls `parent::toArgs()` |
| PHPStan level | Max, from day one, no baseline |
