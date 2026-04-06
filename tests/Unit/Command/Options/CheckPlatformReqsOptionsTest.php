<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Command\Options;

use Manychois\Composery\Command\Options\CheckPlatformReqsOptions;
use PHPUnit\Framework\TestCase;

final class CheckPlatformReqsOptionsTest extends TestCase
{
    public function testDefaultsProduceEmptyArgs(): void
    {
        self::assertSame([], (new CheckPlatformReqsOptions())->toArgs());
    }

    public function testNoDev(): void
    {
        $o = new CheckPlatformReqsOptions();
        $o->noDev = true;
        self::assertSame(['--no-dev'], $o->toArgs());
    }
}
