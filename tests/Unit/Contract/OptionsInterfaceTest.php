<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Contract;

use Manychois\Composery\Command\Options\InstallOptions;
use Manychois\Composery\Contract\OptionsInterface as IOption;
use PHPUnit\Framework\TestCase;

final class OptionsInterfaceTest extends TestCase
{
    public function testStubOptionsImplementsInterface(): void
    {
        $options = new InstallOptions();
        self::assertInstanceOf(IOption::class, $options);
        self::assertSame([], $options->toArgs());
    }
}
