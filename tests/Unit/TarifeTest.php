<?php

declare(strict_types=1);

namespace SpalatorieCovoare\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SpalatorieCovoare\Domain\ComandaCovoare;

final class TarifeTest extends TestCase
{
    /** @return array<string, array{int,bool,int}> */
    public static function cazuri(): array
    {
        return [
            'minim, cu supliment' => [2, true, 180],
            'sub prag' => [29, false, 775],
            'la prag, cu supliment' => [30, true, 800],
            'rotunjire' => [165, false, 3758],
            'maxim' => [300, false, 6795],
            'maxim, cu supliment' => [300, true, 6875],
        ];
    }

    #[DataProvider('cazuri')]
    public function testTarif(int $m, bool $d, int $asteptat): void
    {
        self::assertSame($asteptat, (new ComandaCovoare())->cost($m, $d));
    }
}
