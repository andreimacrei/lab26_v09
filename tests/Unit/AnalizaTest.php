<?php

declare(strict_types=1);

namespace SpalatorieCovoare\Tests\Unit;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use SpalatorieCovoare\Domain\Analiza;
use SpalatorieCovoare\Domain\ComandaCovoare;
use SpalatorieCovoare\Domain\Raport;

final class AnalizaTest extends TestCase
{
    public function testRezumat(): void
    {
        self::assertStringContainsString('V-71 - 800', (new Raport())->rezumat(\SpalatorieCovoare\Domain\inregistrari()));
    }

    public function testAnaliza(): void
    {
        $a = new Analiza(['V-71' => new ComandaCovoare()]);
        self::assertSame('720,00', $a->costFormatat('V-71', 30));
        self::assertSame('comandă mare', $a->eticheta(30));
        self::assertSame('comandă mică', $a->eticheta(29));
        $this->expectException(InvalidArgumentException::class);
        $a->costFormatat('absent', 30);
    }
}
