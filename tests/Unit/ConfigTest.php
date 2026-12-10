<?php

declare(strict_types=1);

namespace SpalatorieCovoare\Tests\Unit;

use Dotenv\Dotenv;
use Dotenv\Exception\ValidationException;
use Dotenv\Repository\Adapter\ArrayAdapter;
use Dotenv\Repository\RepositoryBuilder;
use PHPUnit\Framework\TestCase;
use SpalatorieCovoare\Config;

final class ConfigTest extends TestCase
{
    public function testDsnLipsa(): void
    {
        $repo = RepositoryBuilder::createWithNoAdapters()->addAdapter(ArrayAdapter::class)->make();
        foreach (['APP_ENV' => 'test', 'APP_DEBUG' => 'false', 'COVOR_DB_USER' => '', 'COVOR_DB_PASS' => '', 'COVOR_USCARE_ORE' => '48'] as $key => $value) {
            $repo->set($key, $value);
        }
        $dotenv = Dotenv::create($repo, dirname(__DIR__, 2));
        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('COVOR_DB_DSN');
        Config::validate($dotenv);
    }
}
