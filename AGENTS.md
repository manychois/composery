# Composery — Project Reference

## Purpose

Composery is a strongly-typed PHP library providing a low-level API equivalent to the
Composer CLI. Each Composer command maps to a corresponding method on the `Composer`
class. The library guarantees non-interactive, no-ANSI execution and supports both
blocking and streaming output modes. It shells out exclusively via `proc_open()` — no
Composer PHP API is used.

### Goals

- One method per Composer command, with a consistent signature
- All flags expressed via strongly-typed options objects (`XxxOptions`)
- Package arguments separated from option flags
- `--no-interaction` and `--no-ansi` guaranteed by the runner — never a caller concern
- Blocking and streaming variants for every command
- PHPStan level-max compliant throughout

### Non-goals

- Manifest management (`composer.json` read/write via the runner)
- Package ownership tracking (CMS layer responsibility)
- Queue dispatch or async orchestration
- Opcache invalidation
- HTTP endpoints or admin UI

---

## Package Structure

```
src/
  Composer.php                        # Main entry point, implements ComposerInterface
  Environment.php                     # COMPOSER_HOME, memory_limit, PATH, working dir

  Contract/
    ComposerInterface.php             # Full command interface
    OptionsInterface.php              # toArgs(): list<string>

  Command/
    AbstractGlobalOption.php          # Global flags shared by all commands
    CheckPlatformReqsOptions.php
    DumpAutoloadOptions.php
    InitOptions.php
    InstallOptions.php
    ListFormat.php                    # Text | Json (list-style commands)
    OutdatedOptions.php
    PreferMode.php                    # Dist | Source | None
    RemoveOptions.php
    RequireOptions.php
    ShowOptions.php
    UpdateOptions.php
    ValidateOptions.php

  Runner/
    ComposerRunner.php                # proc_open() execution, stream_select() loop
    ComposerResult.php                # exitCode, output, duration
    OutputLine.php                    # content, source, timestamp
    OutputSource.php (enum)           # Stdout | Stderr
    BinaryLocator.php                 # Resolves composer binary path

  Exception/
    ComposerNotFoundException.php
    ComposerRunFailedException.php

  Schema/
    Project.php                       # Strongly-typed composer.json manifest
    JsonParser.php                    # Type-safe helpers for decoded JSON arrays
    Author.php, Support.php, ...      # Nested value objects mirroring the schema

tests/
  Unit/
    Command/Options/                  # One test class per options class (toArgs() coverage)
    Runner/
      BinaryLocatorTest.php
      ComposerResultTest.php
      NoSystemPathBinaryLocator.php   # Test double: BinaryLocator without PATH lookup
    Schema/                           # parse / jsonSerialize round-trips
  Integration/
    ComposerRunnerTest.php            # Requires composer binary
    ComposerTest.php                  # End-to-end command tests
```

---

## Architecture

### Command execution flow

```
Composer (public API)
  └─ ComposerRunner::stream()          generator; central proc_open() loop
       ├─ BinaryLocator::locate()      resolves binary path
       ├─ Environment::toEnv() builds environment variables
       └─ yields OutputLine            one per line from stdout/stderr
            └─ returns ComposerResult  exit code + combined output + duration
```

Blocking methods drain the generator silently and return `getReturn()`.
Streaming methods return the generator directly to the caller.

### Options assembly

Every command options class is `final` and extends `AbstractGlobalOption`.
`toArgs()` prepends command-specific flags then delegates to `parent::toArgs()`
for the global flags. The runner always appends `--no-interaction --no-ansi`
before any caller-supplied args.

### Binary resolution order (`BinaryLocator`)

1. `binaryPath` set explicitly in `Environment`
2. `$COMPOSER_HOME/composer` or `$COMPOSER_HOME/composer.phar`
3. `which composer` (Unix) / `where composer` (Windows)
4. `composer.phar` in `workingDir`

Throws `ComposerNotFoundException` if none found.

### Schema layer (`Schema\Project`)

`Project::parse(array $json)` converts a decoded `composer.json` array into a
strongly-typed value object. Nested structures become dedicated classes (`Author`,
`Support`, `Autoload`, `Scripts`, `ProjectConfig`, etc.). `Project` implements
`JsonSerializable`; only non-empty/non-null fields are emitted. This layer is
independent of the runner — it performs no I/O and invokes no Composer process.

---

## Key Design Decisions

| Decision | Resolution |
|---|---|
| `--no-interaction` / `--no-ansi` placement | Runner only — never an option property |
| Packages vs options | Separate parameters; packages first, options second with default |
| `non-empty-list` for required packages | PHPStan enforces non-empty at call site for `require`/`remove` |
| Streaming mechanism | Generator with `ComposerResult` as return value via `getReturn()` |
| Blocking implementation | Drains the same generator silently |
| Global options | `AbstractGlobalOption` base class; child calls `parent::toArgs()` |
| PHPStan level | Max, from day one, no baseline |
| No Composer PHP API | Shell out via `proc_open()` only |

---

## PHP Coding Conventions

Full reference: `documentation/internal/php-coding-standard.md`

### File structure

```php
<?php
declare(strict_types=1);

namespace Vendor\Project\Xxx;

use Vendor\Project\Yyy\YyyInterface as IYyy;
```

### Naming

- Interfaces: `XxxInterface`, aliased as `IXxx` via `use ... as IXxx;`
- Methods/Properties: camelCase
- Constants: UPPER_SNAKE_CASE

### Import rules

- Remove unused imports
- Alias interfaces with `Interface` suffix: `use FooInterface as IFoo;`
- Global PHP constants: leading backslash (`\PHP_EOL`) instead of `use const`

### Class code structure order

1. `extends` then `implements` (alphabetical)
2. Constants, Properties, Constructor
3. Methods organized into `#region implements IXxx` / `#endregion` blocks
4. Methods outside regions placed first; then `#region` blocks in declaration order
5. Within each region: static before instance, final before non-final, visibility order (public > protected > private), then alphabetical
6. Property hooks implementing interface members go at the top of their region, before methods

### DocBlocks

- Required on all classes/interfaces and public/protected methods
- Method descriptions: simple present tense verb ending with "s", ending with a period
- One empty line between different annotation types (`@param` vs `@return`)
- Single spaces between tag parts — no column-alignment padding
- Use `@phpstan-` prefixed tags for precision types (e.g. `@phpstan-param callable(T,non-negative-int):bool $predicate`)
- Plain types in `@param`/`@return` for readability; `@phpstan-param`/`@phpstan-return` for exactness

### Override attribute

- Use `#[Override]` on all interface method implementations
- `@inheritDoc` is optional alongside `#[Override]`; omit it or write a full replacement docblock

### Region comments

```php
#region implements ISequence

#[Override]
public function first(): mixed { }

#endregion implements ISequence
```

---

## Quality Gates

Run before completing any task:

1. `composer phpcbf` — auto-fix style
2. `composer phpcs` — verify PSR-12
3. `composer phpstan` — type safety
4. `composer test` — all tests pass
