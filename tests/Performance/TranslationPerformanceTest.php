<?php

namespace Tests\Performance;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TranslationPerformanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_export_endpoint_performance()
    {

        Sanctum::actingAs($this->user, ['*']);
        // Measure execution time
        $startTime = microtime(true);

        $response = $this->getJson('/api/translations/export');

        $endTime = microtime(true);

        $executionTime = $endTime - $startTime;

        $response->assertStatus(200);

        // Ensure the response time is under 1 second
        $this->assertTrue($executionTime < 1, "Execution time exceeded: {$executionTime} seconds");
    }
}
