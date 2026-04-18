<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class SetTenantContext
{
    public function __construct(protected JwtService $jwtService) {}

    public function handle(Request $request, Closure $next): Response
    {
        $tenantId = $this->jwtService->getClaim('tenant_id');

        if (! $tenantId) {
            return response()->json(['error' => 'No tenant selected'], 403);
        }

        $tenant = Cache::remember(
            "tenant:{$tenantId}",
            3600,
            fn () => Tenant::find($tenantId)
        );

        if (! $tenant) {
            return response()->json(['error' => 'Tenant not found'], 404);
        }

        app()->instance('current_tenant_id', $tenant->id);
        app()->instance('current_tenant', $tenant);

        if ($tenant->hasDedicatedDatabase()) {
            $config = $tenant->getDatabaseConfig();

            Config::set('database.connections.tenant.driver', $config['driver']);
            Config::set('database.connections.tenant.host', $config['host']);
            Config::set('database.connections.tenant.port', $config['port']);
            Config::set('database.connections.tenant.database', $config['database']);
            Config::set('database.connections.tenant.username', $config['username']);
            Config::set('database.connections.tenant.password', $config['password']);

            DB::purge('tenant');
            DB::reconnect('tenant');
            DB::setDefaultConnection('tenant');
        }

        return $next($request);
    }
}
