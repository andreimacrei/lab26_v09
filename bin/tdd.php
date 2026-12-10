<?php
declare(strict_types=1);

namespace SpalatorieCovoare;

require dirname(__DIR__) . '/vendor/autoload.php';
$erori = 0;
foreach ([[30, false, 20, 699], [29, true, 19, 855], [300, true, 21, 6672]] as [$m, $d, $v, $expected]) {
    $actual = (new \SpalatorieCovoare\Domain\ComandaCovoare())->cost($m, $d, $v);
    echo "$m / $v: $actual / $expected " . ($actual === $expected ? 'OK' : 'FAIL') . PHP_EOL;
    $erori += (int) ($actual !== $expected);
}
exit($erori > 0 ? 1 : 0);
