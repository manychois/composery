<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Schema;

use Manychois\Composery\Schema\Enum\AuditPolicy;
use Manychois\Composery\Schema\Enum\BinCompat;
use Manychois\Composery\Schema\Enum\BumpAfterUpdate;
use Manychois\Composery\Schema\Enum\GitlabProtocol;
use Manychois\Composery\Schema\Enum\MinimumStability;
use Manychois\Composery\Schema\Enum\PlatformCheck;
use PHPUnit\Framework\TestCase;

final class SchemaEnumTest extends TestCase
{
    public function testMinimumStabilityCases(): void
    {
        self::assertSame('dev', MinimumStability::Dev->value);
        self::assertSame(MinimumStability::Stable, MinimumStability::from('stable'));
    }

    public function testAuditPolicyCases(): void
    {
        self::assertSame(AuditPolicy::Fail, AuditPolicy::from('fail'));
    }

    public function testBinCompatCases(): void
    {
        self::assertSame(BinCompat::Full, BinCompat::from('full'));
    }

    public function testBumpAfterUpdateCases(): void
    {
        self::assertSame(BumpAfterUpdate::NoDev, BumpAfterUpdate::from('no-dev'));
    }

    public function testGitlabProtocolCases(): void
    {
        self::assertSame(GitlabProtocol::Https, GitlabProtocol::from('https'));
    }

    public function testPlatformCheckCases(): void
    {
        self::assertSame(PlatformCheck::Disabled, PlatformCheck::from('0'));
        self::assertSame(PlatformCheck::Enabled, PlatformCheck::from('1'));
    }
}
