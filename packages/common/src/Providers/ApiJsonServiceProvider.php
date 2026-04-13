<?php

namespace Amanah\Common\Providers;

use Illuminate\Support\ServiceProvider;

class ApiJsonServiceProvider extends ServiceProvider
{

    public function boot()
    {
        $router = $this->app->make(\Illuminate\Routing\Router::class);
        $router->aliasMiddleware('force.json', \Amanah\Common\Http\Middleware\ForceJson::class);
    }


    public function register()
    {
    }
}
