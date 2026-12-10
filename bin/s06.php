<?php
declare(strict_types=1);

namespace SpalatorieCovoare;

require dirname(__DIR__) . '/vendor/autoload.php';
$c = new \SpalatorieCovoare\Domain\ComandaCovoare();
foreach ([[2, false], [29, true], [30, false], [32, true]] as [$m, $d]) {
    echo "$m m², domiciliu=" . ($d ? 'da' : 'nu') . ': ' . $c->cost($m, $d) . " lei\n";
}
