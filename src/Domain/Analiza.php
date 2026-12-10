<?php

declare(strict_types=1);

namespace SpalatorieCovoare\Domain;

use InvalidArgumentException;

final class Analiza
{
    /** @param array<string, ComandaCovoare> $comenzi */
    public function __construct(private array $comenzi)
    {
    }

    public function gaseste(string $cod): ?ComandaCovoare
    {
        return $this->comenzi[$cod] ?? null;
    }

    public function costFormatat(string $cod, int $metriPatrati): string
    {
        $obiect = $this->gaseste($cod);
        if ($obiect === null) {
            throw new InvalidArgumentException('Comandă inexistentă.');
        }
        return number_format($obiect->cost($metriPatrati, false), 2, ',', ' ');
    }

    public function eticheta(int $metriPatrati): string
    {
        return $metriPatrati >= 30 ? 'comandă mare' : 'comandă mică';
    }
}
