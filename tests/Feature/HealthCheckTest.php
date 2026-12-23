<?php

namespace Tests\Feature;

use App\Support\ResponseCacheProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    public function test_health_identifies_the_active_release_without_caching(): void
    {
        $this->withoutExceptionHandling();
        $release = str_repeat('a', 40);
        $path = base_path('.release-id');
        File::partialMock();
        File::shouldReceive('isFile')->twice()->with($path)->andReturnTrue();
        File::shouldReceive('get')->twice()->with($path)->andReturn($release . "\n", str_repeat('b', 40));

        $response = $this->getJson('/api/healthz');

        $response->assertOk()->assertExactJson(['status' => 'ok', 'release' => $release]);
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->getJson('/api/healthz')->assertOk()->assertExactJson([
            'status' => 'ok',
            'release' => str_repeat('b', 40),
        ]);
    }

    public function test_health_rejects_missing_or_invalid_release_identity(): void
    {
        $path = base_path('.release-id');
        File::partialMock();
        File::shouldReceive('isFile')->twice()->with($path)->andReturn(false, true);
        File::shouldReceive('get')->once()->with($path)->andReturn('invalid-release');

        $this->getJson('/api/healthz')->assertStatus(503)->assertExactJson(['status' => 'unavailable']);
        $this->getJson('/api/healthz')->assertStatus(503)->assertExactJson(['status' => 'unavailable']);
    }

    public function test_existing_api_authentication_middleware_is_unchanged(): void
    {
        foreach (['api/v1/products', 'api/v1/login', 'api/v1/register'] as $uri) {
            $route = collect(Route::getRoutes())->first(fn ($route) => $route->uri() === $uri);

            $this->assertNotNull($route, "Missing existing route: $uri");
            $this->assertContains('api', $route->gatherMiddleware());
            $this->assertNotContains('auth:api', $route->gatherMiddleware());
            $this->assertNotContains('verify.api.token', $route->gatherMiddleware());
        }
    }

    public function test_cache_is_bypassed_for_both_health_path_forms_only(): void
    {
        config(['responsecache.enabled' => true]);
        $profile = new ResponseCacheProfile();

        $this->assertFalse($profile->enabled(Request::create('/api/healthz')));
        $this->assertFalse($profile->enabled(Request::create('/admin/api/healthz')));
        $this->assertTrue($profile->enabled(Request::create('/api/v1/products')));
    }
}
