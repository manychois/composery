<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Command\Options;

use Manychois\Composery\Command\Options\ValidateOptions;
use PHPUnit\Framework\TestCase;

final class ValidateOptionsTest extends TestCase
{
    public function testDefaultsProduceEmptyArgs(): void
    {
        self::assertSame([], (new ValidateOptions())->toArgs());
    }

    public function testNoCheckAll(): void
    {
        $o = new ValidateOptions();
        $o->noCheckAll = true;
        self::assertSame(['--no-check-all'], $o->toArgs());
    }

    public function testNoCheckLock(): void
    {
        $o = new ValidateOptions();
        $o->noCheckLock = true;
        self::assertSame(['--no-check-lock'], $o->toArgs());
    }

    public function testStrict(): void
    {
        $o = new ValidateOptions();
        $o->strict = true;
        self::assertSame(['--strict'], $o->toArgs());
    }

    public function testAllFlags(): void
    {
        $o = new ValidateOptions();
        $o->noCheckAll = true;
        $o->noCheckLock = true;
        $o->strict = true;
        self::assertSame([
            '--no-check-all',
            '--no-check-lock',
            '--strict',
        ], $o->toArgs());
    }
}
