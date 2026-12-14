<?php

namespace Larashield\Tests\Feature;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Larashield\Models\PermissionGroup;
use Larashield\Models\User;
use Larashield\Policies\PermissionGroupPolicy;
use Larashield\Policies\RolePolicy;
use Larashield\Policies\UserPolicy;
use Larashield\Tests\TestCase;
use Spatie\Permission\Models\Role;

class ServiceProviderTest extends TestCase
{
    public function test_package_config_is_merged(): void
    {
        $this->assertNotNull(config('larashield'));
        $this->assertNotNull(config('permission'));
        $this->assertNotNull(config('setup-config'));
        $this->assertNotNull(config('responsebuilder'));
        $this->assertNotNull(config('resourcebuilder'));
    }

    public function test_api_routes_are_registered(): void
    {
        $paths = collect(Route::getRoutes()->getRoutes())
            ->map(fn ($route) => $route->uri())
            ->all();

        $this->assertContains('api/v1/login', $paths);
        $this->assertContains('api/v1/register', $paths);
        $this->assertContains('api/v1/logout', $paths);
        $this->assertContains('api/v1/users/{user}', $paths);
        $this->assertContains('api/v1/roles/{role}', $paths);
        $this->assertContains('api/v1/permission-groups/{permission_group}', $paths);
        $this->assertContains('api/v1/audit-logs', $paths);
    }

    public function test_permission_middleware_aliases_are_registered(): void
    {
        $router = $this->app['router'];

        $this->assertSame(
            \Spatie\Permission\Middleware\RoleMiddleware::class,
            $router->getMiddleware()['role']
        );
        $this->assertSame(
            \Spatie\Permission\Middleware\PermissionMiddleware::class,
            $router->getMiddleware()['permission']
        );
        $this->assertSame(
            \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            $router->getMiddleware()['role_or_permission']
        );
    }

    public function test_policies_are_auto_registered(): void
    {
        $this->assertInstanceOf(UserPolicy::class, Gate::getPolicyFor(User::class));
        $this->assertInstanceOf(RolePolicy::class, Gate::getPolicyFor(Role::class));
        $this->assertInstanceOf(
            PermissionGroupPolicy::class,
            Gate::getPolicyFor(PermissionGroup::class)
        );
    }

    public function test_install_command_is_registered(): void
    {
        $this->artisan('list')
            ->expectsOutputToContain('larashield:install')
            ->assertExitCode(0);
    }

    public function test_timezone_is_set_from_config(): void
    {
        $this->assertSame(config('larashield.timezone'), config('app.timezone'));
        $this->assertSame(config('app.timezone'), date_default_timezone_get());
    }
}
