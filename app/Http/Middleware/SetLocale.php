<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = null;

        // 1) Priority: Accept-Language header
        if ($request->hasHeader('Accept-Language')) {
            $headerLocale = $request->header('Accept-Language');

            if (in_array($headerLocale, ['ar', 'en'])) {
                $locale = $headerLocale;
            }
        }

        // 2) URL parameter: ?locale=ar
        if (! $locale && $request->has('locale')) {
            $paramLocale = $request->get('locale');

            if (in_array($paramLocale, ['ar', 'en'])) {
                $locale = $paramLocale;
            }
        }

        // 3) Session fallback
        if (! $locale && Session::has('locale')) {
            $sessionLocale = Session::get('locale');

            if (in_array($sessionLocale, ['ar', 'en'])) {
                $locale = $sessionLocale;
            }
        }

        // 4) Default
        if (! $locale) {
            $locale = 'ar';
        }

        // Apply locale
        App::setLocale($locale);
        Session::put('locale', $locale);

        return $next($request);
    }
}
