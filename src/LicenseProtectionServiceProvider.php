<?php

namespace LicenseProtection;

use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Http\Kernel;
use LicenseProtection\Middleware\LicenseCheck;

class LicenseProtectionServiceProvider extends ServiceProvider
{
    public function boot(Kernel $kernel)
    {
        // dd("License Protect package");
        // // Add global middleware without editing Kernel
        $kernel->pushMiddleware(\LicenseProtection\Middleware\LicenseCheck::class);
        // Register middleware globally
        // $this->app['router']->pushMiddlewareToGroup('web', LicenseCheck::class);
        // $this->app['router']->pushMiddlewareToGroup('api', LicenseCheck::class);
    }
}
