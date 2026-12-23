<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_database_is_isolated_in_memory(): void
    {
        $this->assertSame('sqlite', DB::getDefaultConnection());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        $this->assertSame(1, DB::selectOne('SELECT 1 AS value')->value);
    }

    public function test_uninstalled_application_redirects_to_the_installer(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/install/welcome');
    }
}
