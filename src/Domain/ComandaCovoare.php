<?php
declare(strict_types=1);

namespace SpalatorieCovoare\Domain;

use InvalidArgumentException;

final class ComandaCovoare
{
    public function cost(int $metriPatrati, bool $laDomiciliu, int $vizite = 0): int
    {
        if ($metriPatrati < 2 || $metriPatrati > 300) {
            throw new InvalidArgumentException('Parametrul $metriPatrati trebuie să fie între 2 și 300, primit: ' . $metriPatrati . '.');
        }
        $total = 50 + 25 * $metriPatrati;
        if ($metriPatrati >= 30) {
            $total -= intdiv($total * 10, 100);
        }
        if ($vizite >= 20) {
            $total -= intdiv($total * 3, 100);
        }
        return $total + ($laDomiciliu ? 80 : 0);
    }
}
