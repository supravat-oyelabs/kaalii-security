<?php

namespace LicenseProtection\Middleware;

use Closure;

class LicenseCheck
{
    public function handle($request, Closure $next)
    {
        // dd("License server middleware");
        // Your license validation logic
        if (!file_exists(base_path('.license'))) {
            abort(403, 'Invalid license.');
        }

        return $next($request);
    }
}
