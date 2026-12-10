<?php
declare(strict_types=1);

namespace SpalatorieCovoare\Framework\Tests\Feature;

use Illuminate\Foundation\Testing\TestCase;

final class ComandaTest extends TestCase
{
    public function createApplication(): \Illuminate\Foundation\Application
    {
        $app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
        $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        return $app;
    }

    public function testCreare(): void
    {
        $this->postJson('/api/comenzi-covoare', ['metriPatrati' => 32, 'laDomiciliu' => true])->assertCreated()->assertJsonPath('cost', 845);
    }

    public function testInvalid(): void
    {
        $this->postJson('/api/comenzi-covoare', ['metriPatrati' => 301, 'laDomiciliu' => false])->assertUnprocessable()->assertJsonValidationErrors('metriPatrati');
    }

    public function testJsonInvalid(): void
    {
        $response = $this->call('POST', '/api/comenzi-covoare', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json'], '{invalid');
        self::assertContains($response->getStatusCode(), [400, 422]);
    }
}
