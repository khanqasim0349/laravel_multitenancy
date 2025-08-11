<?php

namespace App\TenantFinders;

use App\Models\Tenant as AppTenant;
use Illuminate\Http\Request;
use Spatie\Multitenancy\Contracts\IsTenant;
use Spatie\Multitenancy\TenantFinder\TenantFinder;

class DomainTenantFinder extends TenantFinder
{
    public function findForRequest(Request $request): ?IsTenant
    {
        $host = $request->getHost(); // e.g., tenant1.myapp.test
        $parts = explode('.', $host);

        // Remove main domain parts (myapp.test) and get the first segment as subdomain
        $subdomain = $parts[0] ?? null;

        if (!$subdomain || in_array($subdomain, ['www', 'landlord', 'myapp'])) {
            return null; // No tenant should be resolved for these
        }

        return AppTenant::where('domain', $subdomain)->first();
    }
}
