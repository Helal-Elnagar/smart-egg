<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        $appUrl = config('app.url');
        $shouldForce = is_string($appUrl) && str_starts_with($appUrl, 'https://');

        if ($shouldForce) {
            $isForwardedSecure = strtolower((string) $request->header('X-Forwarded-Proto')) === 'https';

            if (! $request->isSecure() && ! $isForwardedSecure) {
                $httpsUrl = 'https://'.$request->getHttpHost().$request->getRequestUri();

                return redirect()->to($httpsUrl, 301);
            }
        }

        return $next($request);
    }
}
