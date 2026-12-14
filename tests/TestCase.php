<?php

namespace Larashield\Tests;

use Larashield\Providers\LarashieldServiceProvider;
use Larashield\Support\ResponseBuilder\Providers\ResourceServiceProvider;
use Laravel\Sanctum\SanctumServiceProvider;
use MarcinOrlowski\ResponseBuilder\ResponseBuilderServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;
use OwenIt\Auditing\AuditingServiceProvider;
use Spatie\Permission\PermissionServiceProvider;

abstract class TestCase extends BaseTestCase
{
    /**
     * Laravel discovers these automatically in an application; Testbench does
     * not, so they are listed here explicitly.
     */
    protected function getPackageProviders($app): array
    {
        return [
            LarashieldServiceProvider::class,
            ResourceServiceProvider::class,
            ResponseBuilderServiceProvider::class,
            PermissionServiceProvider::class,
            SanctumServiceProvider::class,
            AuditingServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
        $app['config']->set('auth.defaults.guard', 'web');
        $app['config']->set('cache.default', 'array');
    }

    /**
     * Run the package migrations plus the ones the package depends on but does
     * not own (Sanctum tokens, the audit log).
     */
    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../src/database/migrations');
        $this->loadMigrationsFrom(__DIR__ . '/../vendor/laravel/sanctum/database/migrations');

        // The auditing package only ships its migration as a publishable stub,
        // so copy it somewhere loadable for the test run.
        $stub = __DIR__ . '/../vendor/owen-it/laravel-auditing/database/migrations/audits.stub';
        if (is_file($stub)) {
            $dir = sys_get_temp_dir() . '/larashield-audits-migration';
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
            copy($stub, $dir . '/2020_01_01_000000_create_audits_table.php');
            $this->loadMigrationsFrom($dir);
        }
    }
}
