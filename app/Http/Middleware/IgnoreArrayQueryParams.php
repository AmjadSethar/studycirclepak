<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * No page on this site takes an array in its query string (?q=..., ?subject=..., ?page=...).
 * Crafted URLs like ?q[]=x used to reach controllers that expect a string and crash with a 500,
 * so array-valued query parameters are dropped before routing.
 */
class IgnoreArrayQueryParams
{
    public function handle(Request $request, Closure $next): Response
    {
        $query = $request->query->all();
        $clean = array_filter($query, fn ($value) => ! is_array($value));
        if (count($clean) !== count($query)) {
            $request->query->replace($clean); // for GET this is also the request's input bag
        }

        return $next($request);
    }
}
