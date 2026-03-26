<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DealerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isDealer()) {
            abort(403, 'دسترسی غیرمجاز. فقط نمایندگان.');
        }

        return $next($request);
    }
}
