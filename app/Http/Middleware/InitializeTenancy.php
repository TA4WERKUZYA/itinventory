<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Office;
use App\Tenancy\TenantManager;
use Closure;
use Illuminate\Http\Request;

class InitializeTenancy
{
    public function __construct(private TenantManager $tenantManager) {}

    public function handle(Request $request, Closure $next)
    {
        $routeOffice = $request->route('office');

        if ($routeOffice instanceof Office) {
            $office = $routeOffice;
        } elseif ($routeOffice) {
            $office = Office::where('slug', $routeOffice)->first();
        } else {
            $officeId = session('current_office_id');
            $office = $officeId ? Office::find($officeId) : null;
        }

        if ($office) {
            $this->tenantManager->initialize($office);
        }

        return $next($request);
    }
}
