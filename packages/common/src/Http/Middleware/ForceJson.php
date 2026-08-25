<?php

namespace Amanah\Common\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ForceJson
{

    public function handle(Request $request, Closure $next)
    {
        if ($request->is('api/*')) {
            $request->headers->set('Accept', 'application/json');
            return $next($request);
        }

        if ($request->expectsJson()) {
            return $next($request);
        }

        if (! $request->headers->has('accept')) {
            return $next($request);
        }

        $acceptable = $request->getAcceptableContentTypes();

        if (empty($acceptable)) {
            return $next($request);
        }

        foreach ($acceptable as $type) {
            $mime = trim(explode(';', $type, 2)[0]);

            if ($mime === 'application/json' || preg_match('#^application\/.+\+json$#', $mime) || $mime === '*/*') {
                return $next($request);
            }
        }

        $payload = [
            'message' => 'Not Acceptable. API only supports application/json responses.',
            'status' => 406,
        ];

        return response()->json($payload, 406);
    }
}
