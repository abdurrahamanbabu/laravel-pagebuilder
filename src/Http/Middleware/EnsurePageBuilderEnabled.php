<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePageBuilderEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('pagebuilder.enabled', true)) {
            abort(404);
        }

        return $next($request);
    }
}
