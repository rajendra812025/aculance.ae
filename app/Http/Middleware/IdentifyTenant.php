<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Tenant;

class IdentifyTenant
{
    public function handle($request, Closure $next)
    {
        $host = $request->getHost(); // e.g., tenant1.localhost
        $tenant = Tenant::where('subdomain', $host)->first();

        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        app()->instance('currentTenant', $tenant);

        return $next($request);
    }
}
