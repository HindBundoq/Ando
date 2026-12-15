<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStoreApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()->store?->isApproved()) {
            return redirect()->route('vendor.dashboard')->with('error', 'Your store must be approved before you can manage gifts.');
        }

        return $next($request);
    }
}
