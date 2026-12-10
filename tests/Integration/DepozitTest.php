<?php

declare(strict_types=1);

namespace SpalatorieCovoare\Tests\Integration;

use PDO;
use PDOException;
use PHPUnit\Framework\TestCase;
use SpalatorieCovoare\Infrastructure\DepozitComenziCovoare;

final class DepozitTest extends TestCase
{
    private DepozitComenziCovoare $depozit;

    protected function setUp(): void
    {
        $pdo = new PDO('sqlite::memory:', options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $this->depozit = new DepozitComenziCovoare($pdo);
        $this->depozit->migreaza();
        foreach (\SpalatorieCovoare\Domain\inregistrari() as $r) {
            $this->depozit->adauga($r);
        }
    }

    public function testTotal(): void
    {
        self::assertSame(1050, $this->depozit->totalCategorie('sintetic'));
    }

    public function testSuprafata(): void
    {
        self::assertSame(3, $this->depozit->numarCuDurataMinima(26));
    }

    public function testMaxim(): void
    {
        self::assertSame('V-74', $this->depozit->ceaMaiMareValoare());
    }

    public function testDuplicat(): void
    {
        $this->expectException(PDOException::class);
        $this->depozit->adauga(\SpalatorieCovoare\Domain\inregistrari()[0]);
    }
}
