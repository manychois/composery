<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Runner;

use Manychois\Composery\Runner\ComposerResult;
use PHPUnit\Framework\TestCase;

final class ComposerResultTest extends TestCase
{
    public function testSuccessfulWithZeroExitCode(): void
    {
        $result = new ComposerResult(0, 'output', 1.5);
        self::assertTrue($result->successful());
    }

    public function testNotSuccessfulWithNonZeroExitCode(): void
    {
        $result = new ComposerResult(1, 'error', 2.0);
        self::assertFalse($result->successful());
    }

    public function testExitCode(): void
    {
        $result = new ComposerResult(42, '', 0.0);
        self::assertSame(42, $result->exitCode());
    }

    public function testOutput(): void
    {
        $result = new ComposerResult(0, 'hello world', 0.0);
        self::assertSame('hello world', $result->output());
    }

    public function testDuration(): void
    {
        $result = new ComposerResult(0, '', 3.14);
        self::assertSame(3.14, $result->duration());
    }

    public function testEmptyResult(): void
    {
        $result = new ComposerResult(0, '', 0.0);
        self::assertTrue($result->successful());
        self::assertSame(0, $result->exitCode());
        self::assertSame('', $result->output());
        self::assertSame(0.0, $result->duration());
    }

    public function testNegativeExitCode(): void
    {
        $result = new ComposerResult(-1, 'signal', 0.5);
        self::assertFalse($result->successful());
        self::assertSame(-1, $result->exitCode());
    }
}
