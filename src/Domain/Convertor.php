<?php

declare(strict_types=1);

namespace SpalatorieCovoare\Domain;

use DomainException;

final class Convertor
{
    public function __construct(private ComandaCovoare $comanda, private CursValutar $curs)
    {
    }

    public function inValuta(int $metriPatrati, bool $laDomiciliu, string $valuta): float
    {
        $rata = $this->curs->lei($valuta);
        if ($rata <= 0) {
            throw new DomainException('Curs valutar invalid.');
        }
        return round($this->comanda->cost($metriPatrati, $laDomiciliu) / $rata, 2);
    }
}
