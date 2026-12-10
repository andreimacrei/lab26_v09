<?php

declare(strict_types=1);

namespace SpalatorieCovoare\Domain;

final class Raport
{
    /** @param list<array{cod:string,categorie:string,valoare:int,durata:int}> $inreg */
    public function rezumat(array $inreg): string
    {
        $s = '';
        foreach ($inreg as $r) {
            $s .= $r['cod'] . ' - ' . $r['valoare'] . "\n";
        }
        return $s;
    }
}
