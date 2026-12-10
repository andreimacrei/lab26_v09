<?php

declare(strict_types=1);

namespace SpalatorieCovoare\Domain;

interface CursValutar
{
    public function lei(string $valuta): float;
}
