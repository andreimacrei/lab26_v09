<?php

declare(strict_types=1);

namespace SpalatorieCovoare\Tests\Unit;

use DomainException;
use PHPUnit\Framework\TestCase;
use SpalatorieCovoare\Domain\ComandaCovoare;
use SpalatorieCovoare\Domain\Convertor;
use SpalatorieCovoare\Domain\CursValutar;

final class ConvertorTest extends TestCase
{
    public function testEuro(): void
    {
        $stub = $this->createStub(CursValutar::class);
        $stub->method('lei')->willReturn(19.85);
        self::assertSame(37.43, (new Convertor(new ComandaCovoare(), $stub))->inValuta(31, false, 'EUR'));
    }

    public function testCursZero(): void
    {
        $stub = $this->createStub(CursValutar::class);
        $stub->method('lei')->willReturn(0.0);
        $this->expectException(DomainException::class);
        (new Convertor(new ComandaCovoare(), $stub))->inValuta(31, false, 'EUR');
    }
}
