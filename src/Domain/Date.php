<?php

declare(strict_types=1);

namespace SpalatorieCovoare\Domain;

/** @return list<array{cod:string,categorie:string,valoare:int,durata:int}> */
function inregistrari(): array
{
    return [
        ['cod' => 'V-71', 'categorie' => 'lână', 'valoare' => 800, 'durata' => 32],
        ['cod' => 'V-72', 'categorie' => 'sintetic', 'valoare' => 450, 'durata' => 18],
        ['cod' => 'V-73', 'categorie' => 'lână', 'valoare' => 1150, 'durata' => 46],
        ['cod' => 'V-74', 'categorie' => 'mătase', 'valoare' => 1300, 'durata' => 26],
        ['cod' => 'V-75', 'categorie' => 'sintetic', 'valoare' => 600, 'durata' => 24],
    ];
}

/** @param list<array{cod:string,categorie:string,valoare:int,durata:int}> $inreg */
function numarCuDurataMinima(array $inreg, int $minim): int
{
    $n = 0;
    foreach ($inreg as $r) {
        if ($r['durata'] >= $minim) {
            $n++;
        }
    }
    return $n;
}
