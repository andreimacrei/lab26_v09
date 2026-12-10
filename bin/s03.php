<?php
declare(strict_types=1);

namespace SpalatorieCovoare;

require dirname(__DIR__) . '/vendor/autoload.php';
$inreg = \SpalatorieCovoare\Domain\inregistrari();
echo $inreg[0]['valoare_cu_tva'];
function costUnitar(int $metriPatrati): int
{
    return 25 * $metriPatrati;
}
costUnitar('3');
