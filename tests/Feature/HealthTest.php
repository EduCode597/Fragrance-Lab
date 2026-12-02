<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthTest extends TestCase
{
    public function test_application_boots_and_serves_health_endpoint(): void
    {
        $response = $this->get('/up');
        $response->assertOk();
    }
}
