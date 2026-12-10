<?php
declare(strict_types=1);

namespace SpalatorieCovoare;

require dirname(__DIR__) . '/vendor/autoload.php';
$c = Config::load(dirname(__DIR__));
echo 'APP_ENV=' . $c->get('APP_ENV') . PHP_EOL;
echo 'APP_DEBUG=' . ($c->debug() ? 'true' : 'false') . PHP_EOL;
echo 'COVOR_USCARE_ORE=' . $c->get('COVOR_USCARE_ORE') . PHP_EOL;
echo 'DSN: configurat (valoarea nu este afișată).' . PHP_EOL;
