<?php

namespace Larashield\Support\ResponseBuilder\Providers;

use Illuminate\Support\ServiceProvider;
use Larashield\Support\ResponseBuilder\Services\ResourceService;
use Larashield\Support\ResponseBuilder\Contracts\ResourceServiceInterface;
use Larashield\Support\ResponseBuilder\Http\Helpers\ExceptionHandlerHelper;
use Illuminate\Contracts\Debug\ExceptionHandler as ExceptionHandlerContract;
use Throwable;

class ResourceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Merge package configuration
        $this->mergeConfigFrom(__DIR__ . '/../Config/Resourceservice.php', 'resourcebuilder');
        $this->mergeConfigFrom(__DIR__ . '/../Config/responsebuilder.php', 'responsebuilder');

        // Bind ResourceServiceInterface to ResourceService
        $this->app->bind(ResourceServiceInterface::class, ResourceService::class);

        // Bind the facade accessor alias ('responsebuilder')
        $this->app->bind('responsebuilder', function () {
            return new class {
                public function __call($name, $arguments)
                {
                    return \MarcinOrlowski\ResponseBuilder\ResponseBuilder::$name(...$arguments);
                }
            };
        });
    }

    public function boot(): void
    {
        // Publish configuration files
        $this->publishes([
            __DIR__ . '/../Config/Resourceservice.php' => config_path('resourcebuilder.php'),
            __DIR__ . '/../Config/responsebuilder.php' => config_path('responsebuilder.php'),
        ], 'config');

        // Hook into Laravel's core exception handler
        $this->app->resolving(ExceptionHandlerContract::class, function ($handler) {
            if (method_exists($handler, 'renderable')) {
                $handler->renderable(function (Throwable $ex, $request) {
                    return ExceptionHandlerHelper::render($request, $ex);
                });
            }
        });
    }
}
