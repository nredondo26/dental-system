<?php

namespace App\Http\Middleware;

use App\Models\Clinic;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetTenant
{
    public function handle(Request $request, Closure $next)
    {
        // Resolución por subdominio o por columna en usuario autenticado
        $clinic = null;

        if ($request->user()) {
            $clinic = $request->user()->clinic;
        }

        if (!$clinic) {
            $host = $request->getHost();
            $subdomain = explode('.', $host)[0];
            $clinic = Clinic::where('slug', $subdomain)->where('active', true)->first();
        }

        if ($clinic) {
            app()->instance('clinic', $clinic);
            App::setLocale($clinic->locale);
            config(['app.clinic_id' => $clinic->id]);
        }

        return $next($request);
    }
}
