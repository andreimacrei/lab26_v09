<?php
declare(strict_types=1);

namespace SpalatorieCovoare;

require dirname(__DIR__) . '/vendor/autoload.php';
/** @param list<array{cod:string,categorie:string,valoare:int,durata:int}> $inreg */
function numarCuDurataMinimaDefect(array $inreg, int $minim): int
{
    $n = 0;
    foreach ($inreg as $r) {
        if ($r['durata'] > $minim) {
            $n++;
        }
    }
    return $n;
}
$inreg = \SpalatorieCovoare\Domain\inregistrari();
echo 'Defect: ' . numarCuDurataMinimaDefect($inreg, 26) . PHP_EOL;
echo 'Corect: ' . \SpalatorieCovoare\Domain\numarCuDurataMinima($inreg, 26) . PHP_EOL;
