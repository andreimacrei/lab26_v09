<?php

declare(strict_types=1);

namespace SpalatorieCovoare\Tests\Unit;

use PHPUnit\Framework\TestCase;
use SpalatorieCovoare\Domain\ComandaCovoare;

final class ComandaCovoareTest extends TestCase
{
    public function testMinim(): void
    {
        self::assertSame(101, (new ComandaCovoare())->cost(2, false));
    }

    public function testSubPrag(): void
    {
        self::assertSame(855, (new ComandaCovoare())->cost(29, true));
    }

    public function testPrag(): void
    {
        self::assertSame(720, (new ComandaCovoare())->cost(30, false));
    }

    public function testPragInclusiv(): void
    {
        self::assertSame(3, \SpalatorieCovoare\Domain\numarCuDurataMinima(\SpalatorieCovoare\Domain\inregistrari(), 26));
    }
}
