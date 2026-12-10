<?php

declare(strict_types=1);

namespace SpalatorieCovoare;

use Dotenv\Dotenv;
use PDO;
use RuntimeException;

final class Config
{
    public static function load(string $root): self
    {
        $dotenv = Dotenv::createImmutable($root);
        $dotenv->safeLoad();
        return self::validate($dotenv);
    }

    public static function validate(Dotenv $dotenv): self
    {
        $dotenv->required(['APP_ENV', 'APP_DEBUG', 'COVOR_DB_DSN', 'COVOR_DB_USER', 'COVOR_DB_PASS', 'COVOR_USCARE_ORE']);
        $dotenv->required('APP_ENV')->allowedValues(['dev', 'test', 'prod']);
        $dotenv->required('APP_DEBUG')->isBoolean();
        $dotenv->required('COVOR_DB_DSN')->notEmpty();
        $dotenv->required('COVOR_USCARE_ORE')->isInteger();
        return new self();
    }

    public function get(string $key): string
    {
        $v = $_ENV[$key] ?? $_SERVER[$key] ?? null;
        if (!is_string($v)) {
            throw new RuntimeException('Variabilă lipsă: ' . $key);
        }
        return $v;
    }

    public function debug(): bool
    {
        return filter_var($this->get('APP_DEBUG'), FILTER_VALIDATE_BOOLEAN);
    }

    public function pdo(): PDO
    {
        return new PDO($this->get('COVOR_DB_DSN'), $this->get('COVOR_DB_USER'), $this->get('COVOR_DB_PASS'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    }
}
