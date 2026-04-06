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
    Command/Options/                  # toArgs() correctness per options class
    Runner/
      BinaryLocatorTest.php
      ComposerResultTest.php
  Integration/
    ComposerRunnerTest.php            # Requires composer in PATH

phpstan.neon
phpcs.xml
composer.json
```

---

## Phase 1 — Skeleton & Tooling

**Deliverables:** Runnable project with no implementation yet, all tooling configured.

- [ ] `composer.json` — require `php: ^8.2`, dev-require PHPStan, PHP-CS-Fixer, PHPUnit
- [ ] `phpstan.neon` — level max, strict rules, no baseline
- [ ] `phpcs.xml` — PSR-12 base
- [ ] `phpunit.xml` — unit and integration test suites separated
- [ ] GitHub Actions CI — lint, static analysis, unit tests on push
- [ ] Stub `ComposerInterface` with all method signatures (no bodies)
- [ ] Stub `OptionsInterface`

---

## Phase 2 — Options Classes

**Deliverables:** All options classes fully implemented and statically verified.

Each class is `final readonly` with a public constructor of named boolean/enum parameters and a `toArgs(): list<string>` method. No class has a `--no-interaction` flag — that is the runner's concern.

### `PreferMode` enum

```php
enum PreferMode: string
{
    case Dist   = '--prefer-dist';
    case Source = '--prefer-source';
    case None   = '';
}
```

### Commands and their options

| Class | Notable flags |
|---|---|
| `InstallOptions` | `noDev`, `noScripts`, `noAutoloader`, `noProgress`, `optimizeAutoloader`, `classmapAuthoritative`, `ignorePlatformReqs`, `dryRun`, `prefer` |
| `UpdateOptions` | `noDev`, `noScripts`, `lock`, `withDependencies`, `withAllDependencies`, `optimizeAutoloader`, `ignorePlatformReqs`, `dryRun`, `prefer` |
| `RequireOptions` | `dev`, `noUpdate`, `noScripts`, `updateWithDependencies`, `ignorePlatformReqs`, `dryRun`, `prefer` |
| `RemoveOptions` | `dev`, `noUpdate`, `noScripts`, `ignorePlatformReqs`, `dryRun` |
| `DumpAutoloadOptions` | `noDev`, `optimize`, `classmapAuthoritative`, `noScripts` |
| `ValidateOptions` | `noCheckAll`, `noCheckLock`, `strict` |
| `ShowOptions` | `installedOnly`, `selfExclude`, `format (enum: Text\|Json)` |
| `OutdatedOptions` | `direct`, `strict`, `minorOnly`, `format (enum: Text\|Json)` |
| `CheckPlatformReqsOptions` | `noDev` |

- [ ] Implement all options classes
- [ ] Unit test every `toArgs()` — assert exact `list<string>` output for each flag combination
- [ ] PHPStan passes at level max with no errors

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

- [ ] Implement `OutputSource`, `OutputLine`, `ComposerResult`
- [ ] Implement `BinaryLocator` with full resolution chain
- [ ] Implement `ComposerEnvironment`
- [ ] Implement `ComposerRunner::stream()` — the central `proc_open()` generator
- [ ] Unit test `BinaryLocator` resolution priority
- [ ] Unit test `ComposerResult` accessors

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
| Flag sharing across options | Flat duplication — no traits, no base class |
| PHPStan level | Max, from day one, no baseline |
