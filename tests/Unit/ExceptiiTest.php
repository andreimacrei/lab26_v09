<?php

declare(strict_types=1);

namespace SpalatorieCovoare\Tests\Unit;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SpalatorieCovoare\Domain\ComandaCovoare;
use TypeError;

final class ExceptiiTest extends TestCase
{
    /** @return list<array{int}> */
    public static function limite(): array
    {
        return [[1], [301]];
    }

    #[DataProvider('limite')]
    public function testLimite(int $m): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Parametrul $metriPatrati trebuie să fie între 2 și 300, primit: ' . $m . '.');
        (new ComandaCovoare())->cost($m, false);
    }

    public function testStrict(): void
    {
        $this->expectException(TypeError::class);
        require dirname(__DIR__, 2) . '/fixtures/strict.php';
    }
}
