<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Schema;

use Manychois\Composery\Schema\Archive;
use Manychois\Composery\Schema\Author;
use Manychois\Composery\Schema\Autoload;
use Manychois\Composery\Schema\AutoloadDev;
use Manychois\Composery\Schema\Config\AuditConfig;
use Manychois\Composery\Schema\Config\BitbucketOauth;
use Manychois\Composery\Schema\Config\ClientCertificate;
use Manychois\Composery\Schema\Config\FilterConfig;
use Manychois\Composery\Schema\Config\ForgejoToken;
use Manychois\Composery\Schema\Config\GitlabAccessToken;
use Manychois\Composery\Schema\Config\GitlabOauthToken;
use Manychois\Composery\Schema\Config\HttpBasicAuth;
use Manychois\Composery\Schema\ConfigureOption;
use Manychois\Composery\Schema\Dist;
use Manychois\Composery\Schema\Funding;
use Manychois\Composery\Schema\PhpExt;
use Manychois\Composery\Schema\Scripts;
use Manychois\Composery\Schema\Source;
use Manychois\Composery\Schema\Support;
use PHPUnit\Framework\TestCase;

final class SchemaRoundTripTest extends TestCase
{
    /**
     * @param callable(array): object $parse
     */
    private function assertParseJsonRoundTrip(callable $parse, array $data): void
    {
        $first = $parse($data);
        $json = json_encode($first, JSON_THROW_ON_ERROR);
        $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        self::assertIsArray($decoded);
        $second = $parse($decoded);
        self::assertJsonStringEqualsJsonString(
            json_encode($first, JSON_THROW_ON_ERROR),
            json_encode($second, JSON_THROW_ON_ERROR),
        );
    }

    public function testSupportRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            Support::parse(...),
            ['email' => 'a@b.com', 'issues' => 'https://ex/issues'],
        );
    }

    public function testAuthorRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            Author::parse(...),
            ['name' => 'Ada', 'email' => 'a@b.com', 'homepage' => 'https://h', 'role' => 'Dev'],
        );
    }

    public function testFundingRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            Funding::parse(...),
            ['type' => 'github', 'url' => 'https://github.com/sponsor'],
        );
    }

    public function testArchiveRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            Archive::parse(...),
            ['name' => 'dist.zip', 'exclude' => ['/tests']],
        );
    }

    public function testSourceRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            Source::parse(...),
            ['type' => 'git', 'url' => 'https://github.com/x/y', 'reference' => 'abc', 'mirrors' => []],
        );
    }

    public function testDistRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            Dist::parse(...),
            ['type' => 'zip', 'url' => 'https://ex/a.zip', 'reference' => 'r', 'shasum' => 'deadbeef'],
        );
    }

    public function testAutoloadRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            Autoload::parse(...),
            [
                'psr-0' => ['_' => 'lib'],
                'psr-4' => ['App\\' => 'src/'],
                'classmap' => ['src/Legacy.php'],
                'files' => ['bootstrap.php'],
                'exclude-from-classmap' => ['/tests/'],
            ],
        );
    }

    public function testAutoloadDevRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            AutoloadDev::parse(...),
            ['psr-4' => ['Tests\\' => 'tests/']],
        );
    }

    public function testScriptsRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            Scripts::parse(...),
            [
                'post-install-cmd' => ['@composer dump-autoload', 'echo ok'],
                'pre-install-cmd' => 'single',
            ],
        );
    }

    public function testConfigureOptionRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            ConfigureOption::parse(...),
            ['name' => '--with-foo', 'needs-value' => true, 'description' => 'Foo support'],
        );
    }

    public function testPhpExtRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            PhpExt::parse(...),
            [
                'extension-name' => 'ext-xdebug',
                'priority' => 80,
                'support-zts' => false,
                'support-nts' => true,
                'build-path' => '/tmp/build',
                'download-url-method' => 'pecl',
                'os-families' => ['linux'],
                'os-families-exclude' => ['windows'],
                'configure-options' => [
                    ['name' => '--enable-xdebug', 'needs-value' => false],
                ],
            ],
        );
    }

    public function testAuditConfigRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            AuditConfig::parse(...),
            [
                'ignore' => ['pkg/a'],
                'abandoned' => 'fail',
                'filtered' => 'report',
                'ignore-severity' => ['high'],
                'ignore-unreachable' => true,
                'block-insecure' => false,
                'block-abandoned' => true,
                'ignore-abandoned' => ['legacy/pkg'],
            ],
        );
    }

    public function testFilterConfigRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            FilterConfig::parse(...),
            [
                'ignore-unreachable' => true,
                'unfiltered-packages' => ['my-vendor/*'],
                'sources' => ['packagist.org' => ['only' => ['*']]],
            ],
        );
    }

    public function testBitbucketOauthRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            BitbucketOauth::parse(...),
            [
                'consumer-key' => 'ck',
                'consumer-secret' => 'cs',
                'access-token' => 'at',
                'access-token-expiration' => '2030-01-01',
            ],
        );
    }

    public function testClientCertificateRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            ClientCertificate::parse(...),
            ['local_cert' => '/c.pem', 'local_pk' => '/k.pem', 'passphrase' => 's'],
        );
    }

    public function testHttpBasicAuthRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            HttpBasicAuth::parse(...),
            ['username' => 'u', 'password' => 'p'],
        );
    }

    public function testForgejoTokenRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            ForgejoToken::parse(...),
            ['username' => 'u', 'token' => 't'],
        );
    }

    public function testGitlabAccessTokenRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            GitlabAccessToken::parse(...),
            ['username' => 'u', 'token' => 't'],
        );
    }

    public function testGitlabOauthTokenRoundTrip(): void
    {
        $this->assertParseJsonRoundTrip(
            GitlabOauthToken::parse(...),
            ['token' => 'tok', 'expires-at' => '2026-01-01', 'refresh-token' => 'ref'],
        );
    }
}
