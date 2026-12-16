<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStoreOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $store = $user?->store;

        // Existing business-only accounts retain their current access.
        // Personal accounts receive dashboard access only after store approval.
        abort_unless($user && (($user->isVendor() && (! $user->hasVerifiedEmail() || $store)) || ($user->isPersonal() && $store?->isApproved())), 403);

        return $next($request);
    }
}
