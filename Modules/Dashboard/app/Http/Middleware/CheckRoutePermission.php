<?php

namespace Modules\Dashboard\App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRoutePermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get the authenticated admin
        $admin = auth('dashboard')->user();

        // If not authenticated, let the auth middleware handle it
        if (! $admin) {
            return $next($request);
        }

        // Get the current route name
        $routeName = $request->route()->getName();

        // Skip permission check for certain routes
        $excludedRoutes = [
            'dashboard.index',
            'dashboard.notifications',
            'dashboard.settings',
            'dashboard.profile',
            'dashboard.logout',
            'dashboard.locale',
            'dashboard.activity.index',
            'order.orders.delivery-users',
            'order.orders.assign-delivery',
        ];

        if (in_array($routeName, $excludedRoutes)) {
            return $next($request);
        }

        // Check if user has permission to access this route
        if (! $admin->canAccessRoute($routeName)) {
            // Redirect with error message
            noty()->error(__('No Permission'));

            return redirect()->route('dashboard.index');
        }

        return $next($request);
    }
}
