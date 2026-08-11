<?php

namespace App\Http\Middleware;

use BeyondCode\QueryDetector\QueryDetectorMiddleware;
use Closure;
use Illuminate\Http\Request;

class RunQueryDetectorInDebug
{
    public function handle(Request $request, Closure $next)
    {
        if (!config('app.debug')) {
            return $next($request);
        }

        return app(QueryDetectorMiddleware::class)->handle($request, $next);
    }
}
