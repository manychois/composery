<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Command\Options;

use Manychois\Composery\Command\Options\InitOptions;
use Manychois\Composery\Schema\Enum\MinimumStability;
use PHPUnit\Framework\TestCase;

final class InitOptionsTest extends TestCase
{
    public function testDefaultsProduceEmptyArgs(): void
    {
        self::assertSame([], (new InitOptions())->toArgs());
    }

    public function testName(): void
    {
        $o = new InitOptions();
        $o->name = 'vendor/project';
        self::assertSame(['--name=vendor/project'], $o->toArgs());
    }

    public function testNameWithSpaces(): void
    {
        $o = new InitOptions();
        $o->name = 'vendor/my project';
        self::assertSame(['--name=vendor/my project'], $o->toArgs());
    }

    public function testDescription(): void
    {
        $o = new InitOptions();
        $o->description = 'A test package';
        self::assertSame(['--description=A test package'], $o->toArgs());
    }

    public function testAuthor(): void
    {
        $o = new InitOptions();
        $o->author = 'Jane Doe <jane@example.com>';
        self::assertSame(['--author=Jane Doe <jane@example.com>'], $o->toArgs());
    }

    public function testType(): void
    {
        $o = new InitOptions();
        $o->type = 'library';
        self::assertSame(['--type=library'], $o->toArgs());
    }

    public function testHomepage(): void
    {
        $o = new InitOptions();
        $o->homepage = 'https://example.com';
        self::assertSame(['--homepage=https://example.com'], $o->toArgs());
    }

    public function testRequireSingle(): void
    {
        $o = new InitOptions();
        $o->require = ['foo/bar:^1.0'];
        self::assertSame(['--require=foo/bar:^1.0'], $o->toArgs());
    }

    public function testRequireMultiple(): void
    {
        $o = new InitOptions();
        $o->require = ['foo/bar:^1.0', 'baz/qux:^2.0'];
        self::assertSame(['--require=foo/bar:^1.0', '--require=baz/qux:^2.0'], $o->toArgs());
    }

    public function testRequireDevSingle(): void
    {
        $o = new InitOptions();
        $o->requireDev = ['phpunit/phpunit:^11.0'];
        self::assertSame(['--require-dev=phpunit/phpunit:^11.0'], $o->toArgs());
    }

    public function testRequireDevMultiple(): void
    {
        $o = new InitOptions();
        $o->requireDev = ['phpunit/phpunit:^11.0', 'phpstan/phpstan:^2.0'];
        self::assertSame([
            '--require-dev=phpunit/phpunit:^11.0',
            '--require-dev=phpstan/phpstan:^2.0',
        ], $o->toArgs());
    }

    public function testStabilityDev(): void
    {
        $o = new InitOptions();
        $o->stability = MinimumStability::Dev;
        self::assertSame(['--stability=dev'], $o->toArgs());
    }

    public function testStabilityStable(): void
    {
        $o = new InitOptions();
        $o->stability = MinimumStability::Stable;
        self::assertSame(['--stability=stable'], $o->toArgs());
    }

    public function testLicense(): void
    {
        $o = new InitOptions();
        $o->license = 'MIT';
        self::assertSame(['--license=MIT'], $o->toArgs());
    }

    public function testRepositorySingle(): void
    {
        $o = new InitOptions();
        $o->repository = ['https://repo.example.com'];
        self::assertSame(['--repository=https://repo.example.com'], $o->toArgs());
    }

    public function testRepositoryMultiple(): void
    {
        $o = new InitOptions();
        $o->repository = ['https://repo1.example.com', 'https://repo2.example.com'];
        self::assertSame([
            '--repository=https://repo1.example.com',
            '--repository=https://repo2.example.com',
        ], $o->toArgs());
    }

    public function testAutoload(): void
    {
        $o = new InitOptions();
        $o->autoload = 'src/';
        self::assertSame(['--autoload=src/'], $o->toArgs());
    }

    public function testGlobalOptionAppearsAfterCommandSpecificFlags(): void
    {
        $o = new InitOptions();
        $o->name = 'vendor/project';
        $o->noScripts = true;
        self::assertSame(['--name=vendor/project', '--no-scripts'], $o->toArgs());
    }

    public function testAllFlags(): void
    {
        $o = new InitOptions();
        $o->name = 'vendor/project';
        $o->description = 'My package';
        $o->author = 'Jane Doe <jane@example.com>';
        $o->type = 'library';
        $o->homepage = 'https://example.com';
        $o->require = ['foo/bar:^1.0'];
        $o->requireDev = ['phpunit/phpunit:^11.0'];
        $o->stability = MinimumStability::Beta;
        $o->license = 'MIT';
        $o->repository = ['https://repo.example.com'];
        $o->autoload = 'src/';
        self::assertSame([
            '--name=vendor/project',
            '--description=My package',
            '--author=Jane Doe <jane@example.com>',
            '--type=library',
            '--homepage=https://example.com',
            '--require=foo/bar:^1.0',
            '--require-dev=phpunit/phpunit:^11.0',
            '--stability=beta',
            '--license=MIT',
            '--repository=https://repo.example.com',
            '--autoload=src/',
        ], $o->toArgs());
    }
}
