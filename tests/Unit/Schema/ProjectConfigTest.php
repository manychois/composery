<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Schema;

use Manychois\Composery\Schema\Config\ProjectConfig;
use Manychois\Composery\Schema\Enum\BinCompat;
use Manychois\Composery\Schema\Enum\BumpAfterUpdate;
use Manychois\Composery\Schema\Enum\GitlabProtocol;
use Manychois\Composery\Schema\Enum\PlatformCheck;
use PHPUnit\Framework\TestCase;

final class ProjectConfigTest extends TestCase
{
    public function testParseEmpty(): void
    {
        $c = ProjectConfig::parse([]);
        self::assertSame([], $c->platform);
        self::assertTrue($c->allowPlugins);
    }

    public function testParseAndRoundTrip(): void
    {
        $data = [
            'platform' => ['php' => '8.5.0'],
            'allow-plugins' => ['vendor/foo' => true],
            'process-timeout' => 120,
            'audit' => [
                'abandoned' => 'report',
                'ignore' => ['pkg/a'],
            ],
            'filter' => [
                'ignore-unreachable' => true,
                'unfiltered-packages' => ['my/*'],
            ],
            'gitlab-protocol' => 'https',
            'gitlab-oauth' => [
                'gitlab.com' => ['token' => 't', 'expires-at' => '2026-01-01', 'refresh-token' => 'r'],
            ],
            'gitlab-token' => [
                'gitlab.com' => ['username' => 'u', 'token' => 'tok'],
            ],
            'forgejo-token' => [
                'codeberg.org' => ['username' => 'u', 'token' => 'ft'],
            ],
            'http-basic' => [
                'example.com' => ['username' => 'u', 'password' => 'p'],
            ],
            'client-certificate' => [
                'example.com' => ['local_cert' => '/c.pem', 'local_pk' => '/k.pem'],
            ],
            'bitbucket-oauth' => [
                'bitbucket.org' => [
                    'consumer-key' => 'ck',
                    'consumer-secret' => 'cs',
                ],
            ],
            'bin-compat' => 'full',
            'platform-check' => 'php-only',
            'bump-after-update' => 'dev',
            'custom-headers' => [
                'example.com' => ['X-Auth: token'],
            ],
        ];

        $first = ProjectConfig::parse($data);
        self::assertSame(['php' => '8.5.0'], $first->platform);
        self::assertTrue(\is_array($first->allowPlugins));
        self::assertSame(120, $first->processTimeout);
        self::assertNotNull($first->audit);
        self::assertNotNull($first->filter);
        self::assertSame(GitlabProtocol::Https, $first->gitlabProtocol);
        self::assertSame(BinCompat::Full, $first->binCompat);
        self::assertSame(PlatformCheck::PhpOnly, $first->platformCheck);
        self::assertSame(BumpAfterUpdate::Dev, $first->bumpAfterUpdate);

        $json = json_encode($first, JSON_THROW_ON_ERROR);
        $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        self::assertIsArray($decoded);
        $second = ProjectConfig::parse($decoded);
        self::assertJsonStringEqualsJsonString(
            json_encode($first, JSON_THROW_ON_ERROR),
            json_encode($second, JSON_THROW_ON_ERROR),
        );
    }
}
