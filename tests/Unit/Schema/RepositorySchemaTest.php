<?php

declare(strict_types=1);

namespace Manychois\ComposeryTests\Unit\Schema;

use Manychois\Composery\Schema\Repository\ArtifactRepository;
use Manychois\Composery\Schema\Repository\ComposerRepository;
use Manychois\Composery\Schema\Repository\PackageRepository;
use Manychois\Composery\Schema\Repository\PathRepository;
use Manychois\Composery\Schema\Repository\PathRepositoryOptions;
use Manychois\Composery\Schema\Repository\PearRepository;
use Manychois\Composery\Schema\Repository\VcsRepository;
use PHPUnit\Framework\TestCase;

final class RepositorySchemaTest extends TestCase
{
    public function testArtifactRepositoryDefaults(): void
    {
        $r = new ArtifactRepository();
        self::assertSame('', $r->url);
    }

    public function testComposerRepositoryDefaults(): void
    {
        $r = new ComposerRepository();
        self::assertSame('', $r->url);
        self::assertSame([], $r->options);
    }

    public function testPackageRepositoryDefaults(): void
    {
        $r = new PackageRepository();
        self::assertSame([], $r->package);
    }

    public function testPathRepositoryDefaults(): void
    {
        $r = new PathRepository();
        self::assertSame('', $r->url);
    }

    public function testPathRepositoryOptionsDefaults(): void
    {
        $o = new PathRepositoryOptions();
        self::assertSame([], $o->versions);
    }

    public function testPearRepositoryDefaults(): void
    {
        $r = new PearRepository();
        self::assertSame('', $r->url);
    }

    public function testVcsRepositoryDefaults(): void
    {
        $r = new VcsRepository();
        self::assertSame('', $r->url);
    }
}
