<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Tenant;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $schema = $request->route('schema');

        $tenant = Tenant::where('schema_name', $schema)
            ->where('status', true)
            ->first();

        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        DB::statement("SET search_path TO \"$schema\", public");

        return $next($request);
    }
}