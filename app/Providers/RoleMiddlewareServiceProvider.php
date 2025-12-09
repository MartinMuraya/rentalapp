<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;
use App\Http\Middleware\RoleMiddleware;

class RoleMiddlewareServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot(Router $router)
    {
        // Only in local/dev environment
        if ($this->app->environment('local')) {
            $router->aliasMiddleware('role', RoleMiddleware::class);
        }
    }
}
