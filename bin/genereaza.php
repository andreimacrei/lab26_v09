<?php
declare(strict_types=1);

namespace SpalatorieCovoare;

require dirname(__DIR__) . '/vendor/autoload.php';
$root = dirname(__DIR__);
// Bază dedicată măsurătorilor, nu alterează registrul aplicației.
$pdo = new \PDO('sqlite:' . $root . '/var/benchmark.sqlite', options: [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
$d = new \SpalatorieCovoare\Infrastructure\DepozitComenziCovoare($pdo);
$d->migreaza();
$pdo->exec('DROP INDEX IF EXISTS idx_comenzi_covoare_categorie');
$pdo->beginTransaction();
try {
    $pdo->exec('DELETE FROM comenzi_covoare');
    $categorii = ['lână', 'sintetic', 'mătase'];
    for ($i = 1; $i <= 50000; $i++) {
        $d->adauga(['cod' => 'B-' . $i, 'categorie' => $categorii[random_int(0, 2)], 'valoare' => random_int(100, 7000), 'durata' => random_int(2, 300)]);
    }
    $pdo->commit();
} catch (\Throwable $e) {
    $pdo->rollBack();
    throw $e;
}
function masoara(\PDO $pdo, \SpalatorieCovoare\Infrastructure\DepozitComenziCovoare $d): array
{
    $s = $pdo->prepare('EXPLAIN QUERY PLAN SELECT COALESCE(SUM(valoare),0) FROM comenzi_covoare WHERE categorie = ?');
    $s->execute(['sintetic']);
    $plan = $s->fetchAll(\PDO::FETCH_ASSOC);
    $d->totalCategorie('sintetic');
    $t = microtime(true);
    for ($i = 0; $i < 20; $i++) {
        $total = $d->totalCategorie('sintetic');
    }
    return ['medie_ms' => (microtime(true) - $t) * 1000 / 20, 'total' => $total, 'plan' => $plan];
}
$before = masoara($pdo, $d);
$pdo->exec('CREATE INDEX idx_comenzi_covoare_categorie ON comenzi_covoare(categorie)');
$after = masoara($pdo, $d);
$data = ['inregistrari' => 50000, 'repetari' => 20, 'inainte' => $before, 'dupa' => $after];
$out = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
file_put_contents($root . '/var/benchmark.json', $out);
echo $out . PHP_EOL;
