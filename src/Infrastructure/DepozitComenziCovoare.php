<?php

declare(strict_types=1);

namespace SpalatorieCovoare\Infrastructure;

use PDO;
use PDOStatement;
use RuntimeException;

final class DepozitComenziCovoare
{
    public function __construct(private PDO $pdo)
    {
    }

    private function prepare(string $sql): PDOStatement
    {
        $s = $this->pdo->prepare($sql);
        if ($s === false) {
            throw new RuntimeException('Instrucțiunea SQL nu poate fi pregătită.');
        }
        return $s;
    }

    public function migreaza(): void
    {
        $this->pdo->exec('CREATE TABLE IF NOT EXISTS comenzi_covoare (cod TEXT PRIMARY KEY, categorie TEXT NOT NULL, valoare INTEGER NOT NULL CHECK(valoare >= 0), durata INTEGER NOT NULL CHECK(durata BETWEEN 2 AND 300))');
    }

    /** @param array{cod:string,categorie:string,valoare:int,durata:int} $r */
    public function adauga(array $r): void
    {
        $s = $this->prepare('INSERT INTO comenzi_covoare(cod,categorie,valoare,durata) VALUES(:cod,:categorie,:valoare,:durata)');
        $s->execute($r);
    }

    public function totalCategorie(string $cat): int
    {
        $s = $this->prepare('SELECT COALESCE(SUM(valoare),0) FROM comenzi_covoare WHERE categorie = ?');
        $s->execute([$cat]);
        return (int) $s->fetchColumn();
    }

    public function numarCuDurataMinima(int $minim): int
    {
        $s = $this->prepare('SELECT COUNT(*) FROM comenzi_covoare WHERE durata >= ?');
        $s->execute([$minim]);
        return (int) $s->fetchColumn();
    }

    public function ceaMaiMareValoare(): ?string
    {
        $s = $this->prepare('SELECT cod FROM comenzi_covoare ORDER BY valoare DESC,cod LIMIT 1');
        $s->execute();
        $v = $s->fetchColumn();
        return is_string($v) ? $v : null;
    }

    /** @return list<array{cod:string,categorie:string,valoare:int,durata:int}> */
    public function lista(): array
    {
        $s = $this->prepare('SELECT cod,categorie,valoare,durata FROM comenzi_covoare ORDER BY cod LIMIT 100');
        $s->execute();
        $rows = [];
        while (($r = $s->fetch(PDO::FETCH_ASSOC)) !== false) {
            $rows[] = ['cod' => (string) $r['cod'], 'categorie' => (string) $r['categorie'], 'valoare' => (int) $r['valoare'], 'durata' => (int) $r['durata']];
        }
        return $rows;
    }
}
