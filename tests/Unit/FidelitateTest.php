<?php

declare(strict_types=1);

namespace SpalatorieCovoare\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SpalatorieCovoare\Domain\ComandaCovoare;

final class FidelitateTest extends TestCase
{
    /** @return list<array{int,bool,int,int}> */
    public static function cazuri(): array
    {
        return [[30, false, 20, 699], [29, true, 19, 855], [300, true, 21, 6672]];
    }

    #[DataProvider('cazuri')]
    public function testFidelitate(int $m, bool $d, int $vizite, int $cost): void
    {
        self::assertSame($cost, (new ComandaCovoare())->cost($m, $d, $vizite));
    }
}
