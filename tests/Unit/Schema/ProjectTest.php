<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Schema;

use Manychois\Composery\Schema\Enum\MinimumStability;
use Manychois\Composery\Schema\Project;
use PHPUnit\Framework\TestCase;

final class ProjectTest extends TestCase
{
    public function testParseEmpty(): void
    {
        $p = Project::parse([]);
        self::assertNull($p->name);
        self::assertSame([], $p->require);
        self::assertNull($p->support);
        self::assertSame([], $p->authors);
    }

    public function testParseCoreFieldsAndRoundTrip(): void
    {
        $data = [
            'name' => 'vendor/pkg',
            'description' => 'A package',
            'license' => 'MIT',
            'type' => 'library',
            'abandoned' => true,
            'version' => '1.0.0',
            'default-branch' => true,
            'keywords' => ['php', 'composer'],
            'readme' => 'README.md',
            'time' => '2025-01-01T00:00:00+00:00',
            'homepage' => 'https://example.com',
            'support' => ['email' => 'a@b.com'],
            'authors' => [
                ['name' => 'Ada', 'email' => 'ada@example.com'],
            ],
            'funding' => [
                ['type' => 'github', 'url' => 'https://github.com/sponsor'],
            ],
            'require' => ['php' => '^8.5'],
            'require-dev' => ['phpunit/phpunit' => '^12'],
            'replace' => [],
            'conflict' => [],
            'provide' => [],
            'suggest' => [],
            'repositories' => [['type' => 'composer', 'url' => 'https://packages.example.com']],
            'minimum-stability' => 'stable',
            'prefer-stable' => true,
            'autoload' => ['psr-4' => ['App\\' => 'src/']],
            'autoload-dev' => ['psr-4' => ['App\\Tests\\' => 'tests/']],
            'include-path' => ['legacy'],
            'target-dir' => 'Target',
            'bin' => ['bin/app'],
            'config' => ['vendor-dir' => 'v'],

            'scripts' => ['post-install-cmd' => 'echo ok'],
            'scripts-descriptions' => ['post-install-cmd' => 'Runs after install'],
            'scripts-aliases' => ['test' => ['ci']],
            'extra' => ['branch-alias' => ['dev-main' => '1.x']],
            'archive' => ['exclude' => ['/tests']],
            'php-ext' => [
                'extension-name' => 'ext-foo',
                'priority' => 80,
            ],
            'source' => ['type' => 'git', 'url' => 'https://github.com/x/y.git', 'reference' => 'main'],
            'dist' => ['type' => 'zip', 'url' => 'https://ex/a.zip', 'reference' => 'r'],
            'non-feature-branches' => ['main', 'master'],
            '_comment' => 'note',
        ];

        $first = Project::parse($data);
        self::assertSame('vendor/pkg', $first->name);
        self::assertSame('A package', $first->description);
        self::assertSame('MIT', $first->license);
        self::assertSame(MinimumStability::Stable, $first->minimumStability);
        self::assertNotNull($first->support);
        self::assertSame('a@b.com', $first->support->email);
        self::assertCount(1, $first->authors);
        self::assertSame('Ada', $first->authors[0]->name);
        self::assertSame(['php' => '^8.5'], $first->require);
        self::assertNotNull($first->autoload);
        self::assertNotNull($first->scripts);
        self::assertSame(['post-install-cmd' => 'Runs after install'], $first->scripts->descriptions);
        self::assertSame(['test' => ['ci']], $first->scripts->aliases);
        self::assertArrayHasKey('branch-alias', $first->extra);

        $json = json_encode($first, JSON_THROW_ON_ERROR);
        $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        self::assertIsArray($decoded);
        $second = Project::parse($decoded);
        self::assertJsonStringEqualsJsonString(
            json_encode($first, JSON_THROW_ON_ERROR),
            json_encode($second, JSON_THROW_ON_ERROR),
        );
    }

    public function testParseAbandonedReplacementString(): void
    {
        $p = Project::parse(['abandoned' => 'other/pkg']);
        self::assertSame('other/pkg', $p->abandoned);
    }

    public function testParseExtraAsList(): void
    {
        $p = Project::parse(['extra' => [['foo' => 'bar']]]);
        self::assertIsList($p->extra);
        self::assertSame([['foo' => 'bar']], $p->extra);
    }
}
