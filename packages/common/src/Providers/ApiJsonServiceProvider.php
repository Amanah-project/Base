<?php

namespace Amanah\Common\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Debug\ExceptionHandler as ExceptionHandlerContract;
use Amanah\Common\Exceptions\ApiExceptionFormatter;
use Throwable;

class ApiJsonServiceProvider extends ServiceProvider
{

    public function boot()
    {
        $router = $this->app->make(\Illuminate\Routing\Router::class);

        $router->aliasMiddleware('force.json', \Amanah\Common\Http\Middleware\ForceJson::class);
        $router->prependMiddlewareToGroup('api', \Amanah\Common\Http\Middleware\ForceJson::class);

        // Also prepend to the global HTTP kernel to ensure ForceJson runs
        // before authentication middleware regardless of middleware priority.
        $kernel = $this->app->make(\Illuminate\Contracts\Http\Kernel::class);
        if (method_exists($kernel, 'prependMiddleware')) {
            $kernel->prependMiddleware(\Amanah\Common\Http\Middleware\ForceJson::class);
        }

        $handler = $this->app->make(ExceptionHandlerContract::class);

        $handler->renderable(function (Throwable $e, $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            [$body, $status] = ApiExceptionFormatter::format($e, $request);

            return response()->json($body, $status);
        });
    }


    public function register()
    {
    }
}
