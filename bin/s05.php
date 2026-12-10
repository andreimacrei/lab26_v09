<?php
declare(strict_types=1);

namespace SpalatorieCovoare;

$v = 52;
$k = 0;
while ($v <= 913) {
    $v = (31 * $v + 19) % 1039;
    $k++;
    $oprire = $v; // Breakpoint condiționat aici: $v > 913
}
echo "Pragul a fost depășit la pasul $k, valoarea $v\n";
