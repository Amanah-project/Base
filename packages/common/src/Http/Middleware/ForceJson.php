<?php

namespace Amanah\Common\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ForceJson
{

    public function handle(Request $request, Closure $next)
    {
        if (! $request->headers->has('accept')) {
            return $next($request);
        }

        $acceptable = $request->getAcceptableContentTypes();

        if (empty($acceptable)) {
            return $next($request);
        }

        foreach ($acceptable as $type) {
            $mime = trim(explode(';', $type, 2)[0]);

            if ($mime === 'application/json' || preg_match('#^application\/.+\+json$#', $mime)) {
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
