<?php
declare(strict_types=1);

namespace SpalatorieCovoare;

require dirname(__DIR__) . '/vendor/autoload.php';
$config = Config::load(dirname(__DIR__));
$pdo = $config->pdo();
$d = new \SpalatorieCovoare\Infrastructure\DepozitComenziCovoare($pdo);
$d->migreaza();
$s = $pdo->prepare('SELECT COUNT(*) FROM comenzi_covoare');
$s->execute();
if ((int) $s->fetchColumn() === 0) {
    $pdo->beginTransaction();
    try {
        foreach (\SpalatorieCovoare\Domain\inregistrari() as $r) {
            $d->adauga($r);
        }
        $pdo->commit();
    } catch (\Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
echo "SQLite: schema și datele de lucru sunt pregătite.\n";
