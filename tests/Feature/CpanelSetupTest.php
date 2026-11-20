<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CpanelSetupTest extends TestCase
{
    use DatabaseTransactions;

    public function test_cpanel_setup_dashboard_is_accessible(): void
    {
        $response = $this->get('/cpanel-setup');
        $response->assertStatus(200);
        $response->assertSee('Nexteck365');
        $response->assertSee('cPanel Server Configuration');
        $response->assertSee('One-Click Configuration Actions');
    }

    public function test_cpanel_clear_cache_route_executes_successfully(): void
    {
        $response = $this->post('/cpanel-setup/clear-cache');
        $response->assertRedirect();
        $response->assertSessionHas('output');
    }

    public function test_cpanel_storage_link_route_executes_successfully(): void
    {
        $response = $this->post('/cpanel-setup/storage-link');
        $response->assertRedirect();
    }

    public function test_cpanel_setup_falls_back_to_file_session_driver_when_configured_as_database(): void
    {
        config(['session.driver' => 'database']);
        $response = $this->get('/cpanel-setup');
        $response->assertStatus(200);
    }
}
